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
        $users = [
            ['name' => 'Admin LevelUp', 'email' => 'admin@levelup.test', 'role' => 'admin'],
            ['name' => 'Mahasiswa LevelUp', 'email' => 'mahasiswa@levelup.test', 'role' => 'mahasiswa'],
            ['name' => 'Masyarakat LevelUp', 'email' => 'masyarakat@levelup.test', 'role' => 'masyarakat'],
        ];

        foreach ($users as $user) {
            User::query()->updateOrCreate(
                ['email' => $user['email']],
                $user + ['password' => 'password']
            );
        }

        $this->call([
            MissionSeeder::class,
            BadgeSeeder::class,
        ]);
    }
}
