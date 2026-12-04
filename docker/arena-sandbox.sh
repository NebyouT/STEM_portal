#!/bin/bash
# ---------------------------------------------------------------------------
# Code Arena sandbox: compiles and runs untrusted student C++.
# Called by the web app as:  sudo -n -u sandbox /usr/local/bin/arena-sandbox <mode> ...
#
#   selftest
#   compile <dir> <cxx> <flags...>        -> dir/prog, dir/compile.log, dir/compile.exit
#   run     <dir> <binary> <secs> <memKB> [args...]
#                                          -> dir/out.txt, dir/err.txt, dir/exit.txt
#   clean   <dir>
#
# Limits: CPU time, virtual memory, file size, process count, no core dumps,
# empty environment, and no network namespace when the host allows unshare.
# ---------------------------------------------------------------------------
set -u
umask 022

MODE="${1:-}"
shift || true

check_path() {
    case "$1" in
        /tmp/arena/*) ;;
        *) echo "arena-sandbox: path refused" >&2; exit 2 ;;
    esac
    case "$1" in
        *..*) echo "arena-sandbox: path refused" >&2; exit 2 ;;
    esac
}

# Drop network access if user namespaces are available on this host.
NETNS=()
if unshare -rn true >/dev/null 2>&1; then
    NETNS=(unshare -rn)
fi

CLEAN_ENV=(env -i PATH=/usr/local/bin:/usr/bin:/bin LANG=C.UTF-8 LC_ALL=C.UTF-8)

case "$MODE" in
    selftest)
        echo "sandbox-ok uid=$(id -u) net=${#NETNS[@]}"
        ;;

    compile)
        DIR="$1"; CXX="$2"; shift 2
        check_path "$DIR"
        cd "$DIR" || exit 2
        ulimit -t 30            # CPU seconds
        ulimit -v 2000000       # ~2 GB virtual memory (cc1plus needs a lot)
        ulimit -f 100000        # max file size (KB)
        ulimit -c 0
        "${CLEAN_ENV[@]}" HOME="$DIR" TMPDIR="$DIR" \
            timeout -s KILL 30 "${NETNS[@]}" "$CXX" "$@" main.cpp -o prog > compile.log 2>&1
        echo $? > compile.exit
        ;;

    run)
        DIR="$1"; BIN="$2"; SECS="$3"; MEM="$4"; shift 4
        check_path "$DIR"
        check_path "$BIN"
        cd "$DIR" || exit 2
        ulimit -t $((SECS + 1))
        ulimit -v "$MEM"
        ulimit -f 256           # stdout/err and files: 256 KB max
        ulimit -u 64
        ulimit -c 0
        "${CLEAN_ENV[@]}" HOME="$DIR" \
            timeout -s KILL "$SECS" "${NETNS[@]}" "$BIN" "$@" < in.txt > out.txt 2> err.txt
        echo $? > exit.txt
        ;;

    clean)
        check_path "$1"
        rm -rf -- "$1"
        ;;

    *)
        echo "usage: arena-sandbox selftest|compile|run|clean" >&2
        exit 2
        ;;
esac
exit 0
