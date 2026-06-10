<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MedicalTeam;
use Illuminate\Support\Facades\Hash;

class MedicalTeamSeeder extends Seeder
{
    public function run()
    {
        // Menggunakan updateOrCreate agar jika dijalankan berkali-kali tidak akan error duplikat
        MedicalTeam::updateOrCreate(
            ['name' => 'Administrator'], // Karena username sudah tidak ada, kita gunakan 'name'
            [
                'password' => Hash::make('rahasia123'), // Password di-hash demi keamanan
                'role' => 'EMS Management', // Sesuaikan dengan enum di tabel migration
                'is_active' => true,
                'description' => 'Akun khusus Management', // 'bio' diganti menjadi 'description'
                'hierarchy_order' => 1,
            ]
        );
    }
}