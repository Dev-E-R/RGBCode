<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usuario 1 - Alice
        User::firstOrCreate(
            ['email' => 'alice@test.com'],
            [
                'name' => 'Alice Johnson',
                'password' => Hash::make('password123'),
            ]
        );

        // Usuario 2 - Bob
        User::firstOrCreate(
            ['email' => 'bob@test.com'],
            [
                'name' => 'Bob Smith',
                'password' => Hash::make('password123'),
            ]
        );

        // Usuario 3 - Charlie
        User::firstOrCreate(
            ['email' => 'charlie@test.com'],
            [
                'name' => 'Charlie Brown',
                'password' => Hash::make('password123'),
            ]
        );

        echo "\n✅ Usuarios de prueba creados:\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        echo "📧 alice@test.com   🔑 password123\n";
        echo "📧 bob@test.com     🔑 password123\n";
        echo "📧 charlie@test.com 🔑 password123\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    }
}
