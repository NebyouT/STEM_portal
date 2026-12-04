<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

/**
 * Creates the first admin account if it does not exist yet.
 * The container runs this on start when ADMIN_EMAIL and ADMIN_PASSWORD are set,
 * so a Vercel/Render deploy needs no local database access.
 */
class EnsureAdmin extends Command
{
    protected $signature = 'app:ensure-admin {email} {password} {--name=Administrator}';

    protected $description = 'Create an admin user with this email if none exists (never changes an existing user).';

    public function handle(): int
    {
        $email = strtolower(trim($this->argument('email')));
        $password = (string) $this->argument('password');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            $this->error('ADMIN_EMAIL must be an email and ADMIN_PASSWORD at least 8 characters.');

            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->info("Admin $email already exists — left unchanged.");

            return self::SUCCESS;
        }

        User::create([
            'name' => $this->option('name'),
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);
        $this->info("Admin $email created.");

        return self::SUCCESS;
    }
}
