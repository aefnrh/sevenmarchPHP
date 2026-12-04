<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create([
            'name' => 'admin',
            'guard_name' => 'web',
            'description' => 'Administrator dengan akses penuh terhadap seluruh data operasional sistem.',
        ]);

        Role::create([
            'name' => 'dokter',
            'guard_name' => 'web',
            'description' => 'Dokter hewan yang bertanggung jawab terhadap pemeriksaan dan pencatatan rekam medis.',
        ]);
    }
}