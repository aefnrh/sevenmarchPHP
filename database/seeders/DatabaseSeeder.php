<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            ServiceSeeder::class,
        ]);

        // Create default admin user
        User::create([
            'name' => 'Admin Seven March',
            'email' => 'admin@sevenmarchpetcare.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'phone' => '087784461160',
            'address' => 'Jl. Pramuka No. 101, Purwawinangun, Kuningan, Jawa Barat',
        ]);

        // Create default doctor user
        User::create([
            'name' => 'drh. Susi Susilawati',
            'email' => 'dokter@sevenmarchpetcare.com',
            'password' => bcrypt('password'),
            'role' => 'dokter',
            'phone' => '081234567890',
            'address' => 'Jl. Pramuka No. 101, Purwawinangun, Kuningan, Jawa Barat',
        ]);
    }
}
