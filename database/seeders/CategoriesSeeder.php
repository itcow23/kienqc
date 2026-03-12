<?php

namespace Database\Seeders;

use App\Models\Categories;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Categories::insert([
            // Phòng khách
            [
                'name' => 'Sofa',
                'interior_id' => 1,
                'slug' => 'sofa'
            ],
            [
                'name' => 'Bàn trà',
                'interior_id' => 1,
                'slug' => 'ban-tra'
            ],
            [
                'name' => 'Kệ tivi',
                'interior_id' => 1,
                'slug' => 'ke-tivi'
            ],

            // Phòng ngủ
            [
                'name' => 'Giường ngủ',
                'interior_id' => 2,
                'slug' => 'giuong-ngu'
            ],
            [
                'name' => 'Tủ quần áo',
                'interior_id' => 2,
                'slug' => 'tu-quan-ao'
            ],
            [
                'name' => 'Bàn trang điểm',
                'interior_id' => 2,
                'slug' => 'ban-trang-diem'
            ],

            // Phòng ăn
            [
                'name' => 'Bàn ăn',
                'interior_id' => 3,
                'slug' => 'ban-an'
            ],
            [
                'name' => 'Ghế ăn',
                'interior_id' => 3,
                'slug' => 'ghe-an'
            ],
            [
                'name' => 'Tủ bếp',
                'interior_id' => 3,
                'slug' => 'tu-bep'
            ],

            // Phòng làm việc
            [
                'name' => 'Bàn làm việc',
                'interior_id' => 4,
                'slug' => 'ban-lam-viec'
            ],
            [
                'name' => 'Ghế văn phòng',
                'interior_id' => 4,
                'slug' => 'ghe-van-phong'
            ],
            [
                'name' => 'Kệ sách',
                'interior_id' => 4,
                'slug' => 'ke-sach'
            ],

            // Ban công
            [
                'name' => 'Ghế thư giãn',
                'interior_id' => 5,
                'slug' => 'ghe-thu-gian'
            ],
            [
                'name' => 'Bàn nhỏ ban công',
                'interior_id' => 5,
                'slug' => 'ban-nho-ban-cong'
            ],
            [
                'name' => 'Kệ cây cảnh',
                'interior_id' => 5,
                'slug' => 'ke-cay-canh'
            ],

            // Trang trí
            [
                'name' => 'Đèn trang trí',
                'interior_id' => 6,
                'slug' => 'den-trang-tri'
            ],
            [
                'name' => 'Tranh treo tường',
                'interior_id' => 6,
                'slug' => 'tranh-treo-tuong'
            ],
            [
                'name' => 'Thảm trải sàn',
                'interior_id' => 6,
                'slug' => 'tham-trai-san'
            ],
        ]);
    }
}
