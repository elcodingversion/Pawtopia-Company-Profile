<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@siap.ai');
        $password = env('ADMIN_PASSWORD');

        if (! is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new RuntimeException('Set ADMIN_EMAIL to a valid email address before seeding.');
        }

        $minimumPasswordLength = app()->isLocal() ? 8 : 12;

        if (! is_string($password) || strlen($password) < $minimumPasswordLength) {
            throw new RuntimeException("Set ADMIN_PASSWORD to a password with at least {$minimumPasswordLength} characters before seeding.");
        }

        User::query()
            ->firstOrNew(['email' => $email])
            ->forceFill([
                'name' => env('ADMIN_NAME', 'Administrator'),
                'password' => Hash::make($password),
                'role' => 'admin',
            ])
            ->save();
    }
}
