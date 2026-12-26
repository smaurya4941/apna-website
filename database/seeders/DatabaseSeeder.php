<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin login comes from ADMIN_EMAIL / ADMIN_PASSWORD. Without a password
        // the account is still created (blog posts need an author) but gets a
        // random one, so nobody can sign in with it.
        $email = config('app.admin.email');
        $password = config('app.admin.password');

        $admin = User::firstOrNew(['email' => $email]);

        if (! $admin->exists || $password) {
            $admin->fill(['name' => 'Admin', 'password' => $password ?: Str::random(40)]);
            $admin->email_verified_at = now();
            $admin->role = User::ROLE_ADMIN;
            $admin->save();
        }

        $this->call([
            ServiceSeeder::class,
            ProjectSeeder::class,
            FaqSeeder::class,
            TeamMemberSeeder::class,
            BlogSeeder::class,
            TestimonialSeeder::class,
        ]);
    }
}
