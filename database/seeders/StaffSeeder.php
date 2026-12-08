<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $username = config('felaz.staff_seed.username');
        $password = config('felaz.staff_seed.password');

        if (!$username || !$password) {
            return;
        }

        Staff::firstOrCreate(
            ['username' => $username],
            ['password_hash' => Hash::make($password)]
        );
    }
}
