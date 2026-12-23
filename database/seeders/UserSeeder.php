<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Creates the admin user only if no users exist yet.
     */
    public function run(): void
    {
        if (User::count() === 0) {
            User::create([
                'name'     => 'YR Admin',
                'email'    => 'admin@yr.net',
                'password' => Hash::make('Admin@1234'),
            ]);

            $this->command->info('Admin user created: admin@yr.net / Admin@1234');
        } else {
            $this->command->info('Users already exist — skipping admin user creation.');
        }
    }
}
