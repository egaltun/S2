<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // belirlediğim sabit admin
        Admin::create([
            'username' => 'admin',
            'password' => Hash::make('123456'),
            'name' => 'Sistem Yöneticisi'
        ]);

        // faker ile 9 random admin
        \App\Models\Admin::factory(9)->create();
    }
}