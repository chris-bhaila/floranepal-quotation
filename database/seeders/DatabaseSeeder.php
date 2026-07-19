<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Pre-completed profile: dev-login exercises the normal auth-gated
        // app, but intentionally skips the first-login profile capture step
        // real Google logins go through — see routes/dev.php's isolation notes.
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '9800000000',
            'profile_completed_at' => now(),
        ]);
    }
}
