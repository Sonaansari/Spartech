<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
  
public function run()
{
    // Delete all existing records
    DB::table('admins')->truncate();

    // Insert your admin
    Admin::create([
        'name' => 'Spar Tech Admin',
        'email' => 'admin@spartech.com',
        'password' => bcrypt('password123'), // change to your default
    ]);
}

}
