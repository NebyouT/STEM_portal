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

## Deploy on Render (recommended)

The Arena needs to run `g++`, so it is deployed as a **Docker** service.
**Vercel cannot host it**, because Vercel's serverless functions cannot install or run a C++ compiler.

1. On Render, choose **New → Blueprint** and pick this GitHub repository.
   `render.yaml` creates the web service and a PostgreSQL database.
2. Fill in the two secret values when Render asks:
   - `APP_KEY`: run `php artisan key:generate --show` locally and paste the output (`base64:…`).
   - `APP_URL`: the service URL, for example `https://stem-portal.onrender.com`.
3. Deploy. Migrations run automatically on start (`RUN_MIGRATIONS=true`).
4. Open `/admin/arena` and click **Run self-test**. It should say ✅ Working, with *isolated user ✓*.

**Plan size.** Use **Starter** or larger for a class, because every compile needs real CPU.
The free plan works for a quick test, but compiles are slow and the service sleeps when idle.
For 40 or more students at once, use Standard and set `ARENA_MAX_PARALLEL=4`.

**Storage.** Render's disk is temporary. Compiled programs live in `/tmp/arena` and are
cleaned automatically. All student data is in PostgreSQL, so redeploys lose nothing.
Files that users upload to `storage/app/public` need a Render Disk if you want to keep them.

### How student code is isolated

Every program is compiled and run by `docker/arena-sandbox.sh` as a separate `sandbox` user.
That run has:

- CPU, memory, process and file-size limits;
- an empty environment and a hard kill timeout (2 s per run);
- no network, where the host allows it.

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

The **Code Arena check** GitHub Action runs the same check inside the Render Docker image on every push.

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
