<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Pet Grooming',
                'description' => 'Perawatan kecantikan dan kebersihan hewan peliharaan',
                'price' => 150000,
                'duration' => 60,
                'is_active' => true,
            ],
            [
                'name' => 'Pet Shop',
                'description' => 'Belanja aksesori dan kebutuhan hewan peliharaan',
                'price' => 0,
                'duration' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'Praktik Dokter Hewan',
                'description' => 'Konsultasi dan pemeriksaan kesehatan hewan oleh dokter hewan',
                'price' => 200000,
                'duration' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'USG',
                'description' => 'Ultrasound untuk diagnosa medis hewan',
                'price' => 350000,
                'duration' => 45,
                'is_active' => true,
            ],
            [
                'name' => 'Scaling',
                'description' => 'Membersihkan karang gigi pada hewan peliharaan',
                'price' => 250000,
                'duration' => 45,
                'is_active' => true,
            ],
            [
                'name' => 'Cek Darah',
                'description' => 'Pemeriksaan laboratorium darah hewan',
                'price' => 300000,
                'duration' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'Pet Hotel',
                'description' => 'Layanan rawat inap untuk hewan peliharaan',
                'price' => 100000,
                'duration' => 1440,
                'is_active' => true,
            ],
            [
                'name' => 'Laboratorium',
                'description' => 'Pemeriksaan laboratorium lengkap untuk hewan',
                'price' => 200000,
                'duration' => 60,
                'is_active' => true,
            ],
            [
                'name' => 'Steril',
                'description' => 'Pembedahan sterilisasi hewan peliharaan',
                'price' => 750000,
                'duration' => 90,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}