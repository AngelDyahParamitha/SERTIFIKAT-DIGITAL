<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'nama'     => 'Super Admin',
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
        ]);

        Admin::create([
            'nama'     => 'Admin SDM',
            'email'    => 'admin.sdm@gmail.com',
            'password' => Hash::make('admin123'),
        ]);

        $this->command->info('Admin seeded: admin@gmail.com / admin.sdm@gmail.com both with admin123');
    }
}
