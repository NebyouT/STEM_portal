#!/usr/bin/env bash
# Opens every GET page (without route parameters) as a guest and as each seeded
# role, and fails if any page answers with a server error (5xx).
# Usage: smoke.sh <base-url> <container-name>
set -u
BASE="$1"
CONTAINER="$2"
WORK="$(mktemp -d)"
FAILED=0

ROUTES=$(docker exec "$CONTAINER" php artisan route:list --method=GET --json \
  | php -r '$r = json_decode(stream_get_contents(STDIN), true);
            foreach ($r as $x) { if (strpos($x["uri"], "{") === false) echo "/".ltrim($x["uri"], "/"), "\n"; }' \
  | sort -u)

crawl() {
  local who="$1" jar="$2" codes=""
  while read -r path; do
    [ -z "$path" ] && continue
    code=$(curl -s -o "$WORK/body" -w "%{http_code}" -b "$jar" -c "$jar" "$BASE$path")
    codes="$codes $code"
    if [ "${code:0:1}" = "5" ]; then
      FAILED=$((FAILED + 1))
      msg=$(sed -e 's/<[^>]*>//g' "$WORK/body" | grep -m1 -E "Exception|Error|SQLSTATE" | cut -c1-200)
      echo "::error title=Page error ($who)::$path returned $code $msg"
    fi
  done <<< "$ROUTES"
  echo "$who: $(echo "$ROUTES" | wc -l) pages, status codes:$(echo $codes | tr ' ' '\n' | sort | uniq -c | tr '\n' ' ')"
}

login() {
  local jar="$1" email="$2" password="$3"
  token=$(curl -s -b "$jar" -c "$jar" "$BASE/login" | grep -o 'name="_token" value="[^"]*"' | head -n1 | sed 's/.*value="//; s/"$//')
  code=$(curl -s -o /dev/null -w "%{http_code}" -b "$jar" -c "$jar" \
    --data-urlencode "_token=$token" --data-urlencode "email=$email" --data-urlencode "password=$password" "$BASE/login")
  # A successful login redirects away from /login.
  loc=$(curl -s -o /dev/null -w "%{redirect_url}" -b "$jar" "$BASE/login")
  echo "login $email -> $code (now /login redirects to: ${loc:-nothing})"
  [ -n "$loc" ] || { echo "::error title=Login failed::$email could not log in"; FAILED=$((FAILED + 1)); }
}

crawl guest "$WORK/guest"
for acct in "admin@bootcamp.com" "lecturer@bootcamp.com" "student1@bootcamp.com"; do
  jar="$WORK/$acct"
  login "$jar" "$acct" "password"
  crawl "$acct" "$jar"
done

# Code Arena: create a player, then open the arena pages and a few levels.
jar="$WORK/arena"
token=$(curl -s -b "$jar" -c "$jar" "$BASE/arena/login" | grep -o 'name="_token" value="[^"]*"' | head -n1 | sed 's/.*value="//; s/"$//')
curl -s -o /dev/null -b "$jar" -c "$jar" --data-urlencode "_token=$token" --data-urlencode "name=CI Student" \
  --data-urlencode "password=ci1234" --data-urlencode "password_confirmation=ci1234" "$BASE/arena/join"
for path in /arena/placement /arena/map /arena/level/1 /arena/level/8 /arena/progress /arena/leaderboard /arena/playground; do
  code=$(curl -s -o "$WORK/body" -w "%{http_code}" -b "$jar" -c "$jar" "$BASE$path")
  echo "arena $path -> $code"
  # 5xx is always a failure; level 1 and progress must open (proves the player is logged in).
  if [ "${code:0:1}" = "5" ] || { [ "$code" != "200" ] && [[ "$path" =~ ^/arena/(level/1|progress)$ ]]; }; then
    FAILED=$((FAILED + 1))
    echo "::error title=Arena page::$path returned $code"
  fi
done

echo "::notice title=Page check on PostgreSQL::$FAILED page(s) with server errors"
[ "$FAILED" -eq 0 ]
