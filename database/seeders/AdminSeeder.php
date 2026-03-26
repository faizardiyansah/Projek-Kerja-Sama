<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Admin
        User::updateOrCreate(
            ['email' => 'admin@bskji.go.id'],
            [
                'name'       => 'Administrator BSKJI',
                'password'   => Hash::make('admin123!'),
                'role'       => 'admin',
                'jabatan'    => 'Administrator Sistem',
                'unit_kerja' => 'BSKJI Pusat',
                'is_active'  => true,
            ]
        );

        // Buat contoh member
        User::updateOrCreate(
            ['email' => 'member@bskji.go.id'],
            [
                'name'       => 'Member Demo',
                'password'   => Hash::make('member123!'),
                'role'       => 'member',
                'jabatan'    => 'Staf',
                'unit_kerja' => 'BBSPJI',
                'is_active'  => true,
            ]
        );

        $this->command->info('✓ Admin: admin@bskji.go.id | password: admin123!');
        $this->command->info('✓ Member: member@bskji.go.id | password: member123!');
    }
}
