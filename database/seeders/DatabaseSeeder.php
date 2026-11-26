<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Tiket VIP
        User::updateOrCreate(
            ['email' => 'admin@supplier.test'],
            ['name' => 'Admin', 'password' => Hash::make('Supplier123!'), 'role' => 'admin']
        );

        // Tiket reguler
        User::updateOrCreate(
            ['email' => 'staff@supplier.test'],
            ['name' => 'Staff Gudang', 'password' => Hash::make('Staff123!'), 'role' => 'staff']
        );
    }
}