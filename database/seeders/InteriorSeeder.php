<?php

namespace Database\Seeders;

use App\Models\Interior;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class InteriorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Interior::insert([
            [
                'name' => 'Phòng khách',
                'slug' => 'phong-khach'
            ],
            [
                'name' => 'Phòng ngủ',
                'slug' => 'phong-ngu'
            ],
            [
                'name' => 'Phòng bếp',
                'slug' => 'phong-bep'
            ],
            [
                'name' => 'Phòng làm việc',
                'slug' => 'phong-lam-viec'
            ],
            [
                'name' => 'Ban công',
                'slug' => 'ban-cong'
            ],
            [
                'name' => 'Trang trí',
                'slug' => 'trang-tri'
            ],
        ]);
    }
}
