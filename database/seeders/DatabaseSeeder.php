<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([CategorySeeder::class, PageSeeder::class]);

        if (app()->isLocal()) {
            // Local-only admin. Production admin is created with real credentials at go-live.
            User::firstOrCreate(
                ['email' => 'admin@ekpreloved.test'],
                ['name' => 'EK Admin', 'password' => env('SEED_ADMIN_PASSWORD', 'ekpreloved-local')],
            )->forceFill(['is_admin' => true, 'email_verified_at' => now()])->save();

            $this->call(DemoProductSeeder::class);
        }
    }
}
