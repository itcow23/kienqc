<?php

namespace Database\Seeders;

use App\Models\Products;
use App\Models\Categories;
use App\Services\UploadFileService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Products::insert([

            [
                'name' => 'Sofa vải chữ L cao cấp',
                'price' => 14500000,
                'category_id' => 1,
                'description' => 'Sofa vải chữ L phong cách hiện đại, phù hợp phòng khách chung cư',
                'slug' => Str::slug('Sofa vải chữ L cao cấp')
            ],

            [
                'name' => 'Sofa da thật 3 chỗ',
                'price' => 22000000,
                'category_id' => 1,
                'description' => 'Sofa da bò thật sang trọng cho phòng khách cao cấp',
                'slug' => Str::slug('Sofa da thật 3 chỗ')
            ],

            [
                'name' => 'Bàn trà gỗ sồi mặt đá',
                'price' => 4200000,
                'category_id' => 2,
                'description' => 'Bàn trà gỗ sồi tự nhiên mặt đá sang trọng',
                'slug' => Str::slug('Bàn trà gỗ sồi mặt đá')
            ],

            [
                'name' => 'Bàn trà tròn hiện đại',
                'price' => 2900000,
                'category_id' => 2,
                'description' => 'Bàn trà tròn phong cách tối giản',
                'slug' => Str::slug('Bàn trà tròn hiện đại')
            ],

            [
                'name' => 'Kệ tivi gỗ MDF chống ẩm',
                'price' => 3800000,
                'category_id' => 3,
                'description' => 'Kệ tivi thiết kế hiện đại phù hợp chung cư',
                'slug' => Str::slug('Kệ tivi gỗ MDF chống ẩm')
            ],

            [
                'name' => 'Giường ngủ gỗ sồi 1m6',
                'price' => 9200000,
                'category_id' => 4,
                'description' => 'Giường ngủ gỗ sồi tự nhiên chắc chắn',
                'slug' => Str::slug('Giường ngủ gỗ sồi 1m6')
            ],

            [
                'name' => 'Giường ngủ bọc nệm cao cấp',
                'price' => 13500000,
                'category_id' => 4,
                'description' => 'Giường ngủ bọc nệm phong cách châu Âu',
                'slug' => Str::slug('Giường ngủ bọc nệm cao cấp')
            ],

            [
                'name' => 'Tủ quần áo 4 cánh hiện đại',
                'price' => 8700000,
                'category_id' => 5,
                'description' => 'Tủ quần áo gỗ MDF chống ẩm',
                'slug' => Str::slug('Tủ quần áo 4 cánh hiện đại')
            ],

            [
                'name' => 'Bàn trang điểm gương LED',
                'price' => 3500000,
                'category_id' => 6,
                'description' => 'Bàn trang điểm hiện đại tích hợp gương LED',
                'slug' => Str::slug('Bàn trang điểm gương LED')
            ],

            [
                'name' => 'Bộ bàn ăn 6 ghế gỗ sồi',
                'price' => 12500000,
                'category_id' => 7,
                'description' => 'Bộ bàn ăn gỗ sồi cho gia đình 6 người',
                'slug' => Str::slug('Bộ bàn ăn 6 ghế gỗ sồi')
            ],

            [
                'name' => 'Bộ bàn ăn mặt đá 4 ghế',
                'price' => 9800000,
                'category_id' => 7,
                'description' => 'Bộ bàn ăn mặt đá sang trọng',
                'slug' => Str::slug('Bộ bàn ăn mặt đá 4 ghế')
            ],

            [
                'name' => 'Ghế ăn bọc nệm cao cấp',
                'price' => 1200000,
                'category_id' => 8,
                'description' => 'Ghế ăn bọc nệm êm ái',
                'slug' => Str::slug('Ghế ăn bọc nệm cao cấp')
            ],

            [
                'name' => 'Tủ bếp gỗ MDF phủ Acrylic',
                'price' => 25000000,
                'category_id' => 9,
                'description' => 'Tủ bếp hiện đại chống ẩm',
                'slug' => Str::slug('Tủ bếp gỗ MDF phủ Acrylic')
            ],

            [
                'name' => 'Bàn làm việc gỗ 1m4',
                'price' => 3200000,
                'category_id' => 10,
                'description' => 'Bàn làm việc rộng rãi cho văn phòng tại nhà',
                'slug' => Str::slug('Bàn làm việc gỗ 1m4')
            ],

            [
                'name' => 'Ghế xoay văn phòng công thái học',
                'price' => 3500000,
                'category_id' => 11,
                'description' => 'Ghế xoay hỗ trợ cột sống khi làm việc lâu',
                'slug' => Str::slug('Ghế xoay văn phòng công thái học')
            ],

            [
                'name' => 'Kệ sách gỗ 5 tầng',
                'price' => 2100000,
                'category_id' => 12,
                'description' => 'Kệ sách gỗ nhỏ gọn',
                'slug' => Str::slug('Kệ sách gỗ 5 tầng')
            ],

            [
                'name' => 'Ghế thư giãn ban công mây nhựa',
                'price' => 2800000,
                'category_id' => 13,
                'description' => 'Ghế thư giãn ban công phong cách resort',
                'slug' => Str::slug('Ghế thư giãn ban công mây nhựa')
            ],

            [
                'name' => 'Bàn tròn nhỏ ban công',
                'price' => 950000,
                'category_id' => 14,
                'description' => 'Bàn nhỏ đặt ban công uống trà',
                'slug' => Str::slug('Bàn tròn nhỏ ban công')
            ],

            [
                'name' => 'Kệ cây cảnh 3 tầng',
                'price' => 780000,
                'category_id' => 15,
                'description' => 'Kệ đặt chậu cây trang trí',
                'slug' => Str::slug('Kệ cây cảnh 3 tầng')
            ],

            [
                'name' => 'Đèn thả trần phòng khách',
                'price' => 2600000,
                'category_id' => 16,
                'description' => 'Đèn trang trí phong cách hiện đại',
                'slug' => Str::slug('Đèn thả trần phòng khách')
            ],

            [
                'name' => 'Tranh canvas treo tường nghệ thuật',
                'price' => 890000,
                'category_id' => 17,
                'description' => 'Tranh trang trí phòng khách',
                'slug' => Str::slug('Tranh canvas treo tường nghệ thuật')
            ],

            [
                'name' => 'Thảm trải sàn phòng khách cao cấp',
                'price' => 1800000,
                'category_id' => 18,
                'description' => 'Thảm trải sàn mềm mại chống trượt',
                'slug' => Str::slug('Thảm trải sàn phòng khách cao cấp')
            ]

        ]);
    }


}
