<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Accounts;
use Illuminate\Support\Facades\Hash;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Accounts::insert([
            [
                'email' => 'admin@example.com', 
                'password' => Hash::make('admin123'), 
                'role_id' => 1
            ],
          
        ]);
    }
}
