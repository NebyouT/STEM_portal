<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Database not connected</title>
    <style>
        body { font-family: system-ui, -apple-system, "Segoe UI", sans-serif; background: #f5f7fb; color: #1f2937; margin: 0; padding: 2rem 1rem; }
        .card { max-width: 720px; margin: 0 auto; background: #fff; border: 1px solid #e5e7eb; border-radius: 16px; padding: 2rem; }
        h1 { margin-top: 0; color: #1b4da1; font-size: 1.5rem; }
        code { background: #eef2ff; padding: .1rem .35rem; border-radius: 6px; font-size: .9em; }
        li { margin: .45rem 0; line-height: 1.5; }
        .muted { color: #6b7280; font-size: .9rem; }
    </style>
</head>
<body>
<div class="card">
    <h1>🔌 The website can't reach its database</h1>
    <p>Students: please try again later. This is a setup problem, not something you did.</p>

    <p><b>For the teacher / admin</b>. The site is trying to use <code>{{ $connection }}</code>
        @if($host) at <code>{{ $host }}</code>@endif.
        @if($local)
            That address is the server itself, so it only works on your own computer (XAMPP), not on Vercel.
        @endif
    </p>
    <ol>
        <li>In Vercel open your project → <b>Storage</b> → <b>Create Database</b> → <b>Neon (Postgres)</b>, and connect it to this project.
            That adds <code>DATABASE_URL</code>, and the site uses it automatically.</li>
        <li>In <b>Settings → Environment Variables</b>, delete the variables copied from your local <code>.env</code>
            that start with <code>DB_</code>. Make sure <code>APP_KEY</code> is set, and set <code>APP_ENV=production</code> and <code>APP_DEBUG=false</code>.</li>
        <li>Optional: add <code>ADMIN_EMAIL</code> and <code>ADMIN_PASSWORD</code> to have your admin account created.</li>
        <li><b>Deployments → Redeploy</b>. The tables are created automatically when the site starts.</li>
    </ol>
    <p class="muted">Using your own hosted MySQL instead? Set <code>DB_CONNECTION=mysql</code> and
        <code>DB_URL=mysql://user:password@host:3306/database</code>.</p>
</div>
</body>
</html>
