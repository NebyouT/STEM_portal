# DDU Summer Bootcamp Portal + Code Arena

Student portal for the Dire Dawa University STEM Summer Bootcamp (Laravel 12), with
**Code Arena**: 100 C++ game levels that follow the *STEM Computer Programming Module*
chapter by chapter, graded by a real `g++` compiler.

## Code Arena at a glance

| Tier | Game | Module chapter |
|---|---|---|
| 1 | Boot Sequence | Ch 1 + 2.1–2.3 (algorithms, program structure, `cout`) |
| 2 | Data Forge | 2.4–2.7 (variables, data types, `cin`) |
| 3 | Operator Reactor | 2.8–2.10 (operators, precedence, casting) |
| 4 | Decision Circuitry | 3.1–3.4 (`if`, `switch`) |
| 5 | Loop Factory | 3.5 (`for`, `while`, `do…while`, nested loops) |
| 6 | Function Lab & Recursion Tower | Ch 4 (functions, overloading, recursion) |
| 7 | Array Grid & Maze Engine | 5.1–5.3 (1D/2D arrays, search, sort) |
| 8 | Pointer Surgeon & Cipher Lab | 5.4–5.8 (strings, pointers, dynamic memory) |
| 9 | Struct Blueprint Forge | Ch 6 (structures) |
| 10 | File Vault & Hero Arena | Ch 7 (file I/O) + final challenges |

- **Login:** students join with their name and a simple password at `/arena`.
  New players take a short placement check that picks their starting tier.
- **Level types:** quiz, drag-and-drop code blocks (works on phones), predict the output,
  fill the blanks, write code, and fix the bug (the Bug Bounty levels).
- **Hints:** 1 Nudge (free), 2 Diagnostic, 3 Scaffold. Each hint after the first costs a star.
- **Hacker Terminal:** every code level has a terminal. Type `help`, `run`, `submit`,
  `tests`, `hint`, or `man cout`.
- **Telemetry:** every attempt stores the error type, the time taken, and hints used.
  The student's *My Progress* page shows mastery for each concept and their common mistakes.
- **Old module code works:** the Turbo C++ style used in the module (`#include <iostream.h>`,
  `void main()`, `conio.h`, `getch()`, `clrscr()`, `system("pause")`) compiles,
  using compatibility headers in `resources/arena/compat`.
- **Grading is on the server:** answers, solutions and hidden tests never reach the browser.

### Teacher / admin

`/admin/arena` (admin or lecturer role) lets you:

- see each player's progress, stars, XP, hints and attempts, and read their submitted code;
- see the class's hardest levels and most common mistakes, to plan re-teaching;
- open tiers for everyone as you teach each chapter, or switch on free play;
- reset a student's password or delete a player;
- run the **C++ compiler self-test** (it shows whether the compiler and sandbox work).

The seeder (`php artisan db:seed`) creates `admin@bootcamp.com` with the password `password`, plus demo
accounts. **On a public server, change that password right after the first login** (or create the admin
with tinker instead of seeding).

## Deploy on Vercel

The Arena has to run `g++`, so the site is one Docker image: Apache, PHP 8.3 and g++.
Vercel runs it with its **Container Runtime**, which is in beta and available on all plans.
`vercel.json` already tells Vercel to do this.

1. **Import:** on vercel.com choose **Add New → Project** and import `NebyouT/STEM_portal`.
   Keep the root folder as `./` and don't change the build settings.
2. **Database:** in the project open **Storage → Create Database → Neon (Postgres)** and connect
   it to the project. That adds `DATABASE_URL`, and the app switches to PostgreSQL by itself.
   *(To use your own MySQL instead, set `DB_CONNECTION=mysql` and `DB_URL=mysql://user:pass@host:3306/dbname`.)*
3. **Environment variables** (Settings → Environment Variables):

   | Name | Value |
   |---|---|
   | `APP_KEY` | the output of `php artisan key:generate --show` (required) |
   | `ADMIN_EMAIL`, `ADMIN_PASSWORD` | your admin login; it is created on first start (password at least 8 characters) |
   | `APP_URL` | your site address, e.g. `https://stem-portal.vercel.app` (optional) |
   | `SESSION_SECURE_COOKIE` | `true` |

4. **Deploy** (or **Redeploy** after adding the variables). On start, the container creates the
   tables and your admin account.
5. Log in, open `/admin/arena` and click **Run self-test**. It should say ✅ Working and show the g++ version.

If the first deploy builds a static "Vite" site instead of the container, set the framework
to Container once with the Vercel CLI (`vercel project update --framework container --yes`)
and redeploy.

**"Connection refused … Host: 127.0.0.1" or "The website can't reach its database".**
This means the Vercel project has `DB_*` variables copied from your local `.env`. They point at XAMPP on
your own PC, which Vercel can't reach. To fix it:

1. Connect a Neon database (step 2 above).
2. Delete the `DB_*` variables in Vercel.
3. Set `APP_ENV=production` and `APP_DEBUG=false`. Debug mode shows error details to everyone.
4. Redeploy.

Once `DATABASE_URL` exists, the site uses it even if old `DB_HOST=127.0.0.1` values are left over.
Don't import your whole local `.env` into Vercel.

**Cost on the Hobby (free) plan.** Hobby includes 4 hours of active CPU a month, and each
compile uses about half a second to one second. That is enough to try the Arena and for small groups.
A full class compiling all day can use it up, and Vercel then pauses a Hobby site until the next month.
For the camp, either use **Pro** or move the compiling to a separate runner (next section).

### Optional: a separate C++ runner

The same image can do only the compiling while the website stays on Vercel. This makes sense
when Vercel CPU limits or costs are a problem. A Render **Starter** service ($7/month, no sleeping) handles a class.

1. On Render, choose **New → Web Service**, pick this repository, and set Runtime to **Docker**.
2. Add these variables there: `APP_KEY` (any `key:generate` value), `ARENA_RUNNER_TOKEN` (a long random
   string), `RUN_MIGRATIONS=false`, `CACHE_STORE=file`, `SESSION_DRIVER=array`,
   `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`.
3. On Vercel, add `ARENA_RUNNER_URL=https://<your-runner>.onrender.com` and the **same**
   `ARENA_RUNNER_TOKEN`, then redeploy. The self-test then shows `remote · …`.

The runner only answers requests that carry the token, and it checks every program again
before compiling it.

## Deploy everything on Render (alternative)

1. On Render, choose **New → Blueprint** and pick this repository. `render.yaml` creates the
   web service and a PostgreSQL database.
2. Fill in `APP_KEY` and `APP_URL` when asked, and add `ADMIN_EMAIL` / `ADMIN_PASSWORD`.
3. Use the **Starter** plan or larger for a class. The free plan sleeps when idle and compiles slowly.

## Storage

Each container's disk is temporary on both Vercel and Render. Compiled programs live in `/tmp/arena`
and are cleaned automatically. All student and Arena data is in the database, so redeploys lose nothing.

### How student code is isolated

Every program is compiled and run by `docker/arena-sandbox.sh` as a separate `sandbox` user.
That run has:

- CPU, memory, process and file-size limits;
- an empty environment and a hard kill timeout (2 s per run);
- no network, where the host allows it.

If a host does not allow switching users (the self-test then shows `script` instead of *isolated user ✓*), programs still run with all the limits above.

On top of that, `app/Arena/SourceGuard.php` blocks dangerous calls such as `system`, `fork` and
sockets, plus reaching outside the working folder. Only a few compiles run at once
(`ARENA_MAX_PARALLEL`), and each student is rate limited to 30 runs per minute.

## Local development (Windows / XAMPP)

```powershell
composer install
npm install
npm run build
php artisan migrate
php artisan serve
```

To use the Arena's compiler locally, install a MinGW-w64 `g++` (for example WinLibs or
w64devkit) and put it on `PATH`, or set `ARENA_CXX=C:\path\to\g++.exe` in `.env`.
Without a compiler, the quiz, blocks, predict and fill levels still work, and code levels
show "The C++ compiler is not installed on this server".

Check every level (it compiles each reference solution and runs all the tests):

```powershell
php artisan arena:verify
```

The **Code Arena check** GitHub Action builds the Docker image that Vercel and Render run, compiles every level in it, boots it on port 80 like Vercel, and runs the check again through the runner API, on every push.

## Where things are

| Path | What |
|---|---|
| `resources/arena/levels/tier-XX.php` | The 100 levels (prompt, starter code, tests, hints, explanation) |
| `resources/arena/tiers.php`, `concepts.php`, `placement.php`, `manual.php` | Tiers, concepts, placement questions, `man` pages |
| `app/Arena/` | Compiler runner, grader, progression, error explainer, source guard |
| `app/Http/Controllers/Arena/` | Student game routes |
| `app/Http/Controllers/Admin/ArenaController.php` | Teacher dashboard |
| `resources/js/arena.js`, `resources/css/arena.css` | Game UI (Alpine.js, CodeMirror, SortableJS) |
| `Dockerfile`, `docker/`, `render.yaml` | Deployment |

To add or change a level, edit its tier file, then run `php artisan arena:verify --level=ID`.
