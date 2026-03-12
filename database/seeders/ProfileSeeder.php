<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Profiles;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Profiles::insert([
            [
                'account_id' => 1, 
                'full_name' => 'Admin', 
                'phone_number' => '1234567890', 
                'address' => '123 Admin Street'
            ],
          
        ]);
    }
}
