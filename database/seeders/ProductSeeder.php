<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $catMap = Category::pluck('id', 'slug');

        $products = [
            // ── Giày Thể Thao ──────────────────────────────────────
            ['category_slug' => 'giay-the-thao', 'brand' => 'Nike',    'name' => 'Nike Air Max 270',       'price' => 2990000, 'sale_price' => 2490000,
             'description' => 'Giày thể thao Nike Air Max 270 với đệm khí lớn, êm ái cho cả ngày dài. Thiết kế hiện đại phù hợp mọi hoạt động thể thao.',
             'sizes' => ['38','39','40','41','42','43'], 'colors' => ['Đen/Trắng','Trắng/Đỏ','Xanh Navy'], 'stock' => 50,
             'images' => [
                 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&auto=format&fit=crop&q=80',
                 'https://images.unsplash.com/photo-1595341888016-a392ef81b7de?w=600&auto=format&fit=crop&q=80',
             ]],

            ['category_slug' => 'giay-the-thao', 'brand' => 'Adidas',  'name' => 'Adidas Ultraboost 22',   'price' => 3490000, 'sale_price' => null,
             'description' => 'Công nghệ Boost mang lại năng lượng bật trở lại mỗi bước chân. Phần upper Primeknit ôm chân hoàn hảo.',
             'sizes' => ['38','39','40','41','42'], 'colors' => ['Đen','Trắng','Xám'], 'stock' => 35,
             'images' => [
                 'https://images.unsplash.com/photo-1595341888016-a392ef81b7de?w=600&auto=format&fit=crop&q=80',
                 'https://images.unsplash.com/photo-1579338559194-a162d19bf842?w=600&auto=format&fit=crop&q=80',
             ]],

            ['category_slug' => 'giay-the-thao', 'brand' => 'Puma',    'name' => 'Puma RS-X Reinvention',  'price' => 1990000, 'sale_price' => 1590000,
             'description' => 'Thiết kế retro chunky đặc trưng của Puma. Đế ngoài cao su bền bỉ, đế giữa êm ái.',
             'sizes' => ['38','39','40','41','42','43'], 'colors' => ['Trắng/Đỏ','Đen/Vàng'], 'stock' => 40,
             'images' => [
                 'https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=600&auto=format&fit=crop&q=80',
                 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&auto=format&fit=crop&q=80',
             ]],

            // ── Giày Chạy Bộ ───────────────────────────────────────
            ['category_slug' => 'giay-chay-bo', 'brand' => 'Nike',     'name' => 'Nike React Infinity Run',  'price' => 3200000, 'sale_price' => null,
             'description' => 'Được thiết kế để giảm chấn thương khi chạy. Đế React mang lại cảm giác êm ái và phản lực tốt.',
             'sizes' => ['38','39','40','41','42','43'], 'colors' => ['Trắng','Xanh Lam','Đen'], 'stock' => 28,
             'images' => [
                 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?w=600&auto=format&fit=crop&q=80',
                 'https://images.unsplash.com/photo-1571945153237-4929e783af4a?w=600&auto=format&fit=crop&q=80',
             ]],

            ['category_slug' => 'giay-chay-bo', 'brand' => 'Asics',    'name' => 'ASICS Gel-Nimbus 25',      'price' => 3800000, 'sale_price' => 3200000,
             'description' => 'Công nghệ GEL giảm xóc tuyệt vời. Phù hợp cho người chạy đường dài trên mọi địa hình.',
             'sizes' => ['38','39','40','41','42'], 'colors' => ['Trắng/Bạc','Xanh/Vàng'], 'stock' => 20,
             'images' => [
                 'https://images.unsplash.com/photo-1539185441755-769473a23570?w=600&auto=format&fit=crop&q=80',
                 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=600&auto=format&fit=crop&q=80',
             ]],

            ['category_slug' => 'giay-chay-bo', 'brand' => 'New Balance', 'name' => 'New Balance Fresh Foam 1080', 'price' => 4200000, 'sale_price' => null,
             'description' => 'Đế Fresh Foam siêu mềm cho trải nghiệm chạy bộ như mây. Lý tưởng cho chạy bộ marathon.',
             'sizes' => ['39','40','41','42','43'], 'colors' => ['Đen','Trắng'], 'stock' => 15,
             'images' => [
                 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=600&auto=format&fit=crop&q=80',
                 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?w=600&auto=format&fit=crop&q=80',
             ]],

            // ── Giày Sneaker ────────────────────────────────────────
            ['category_slug' => 'giay-sneaker', 'brand' => 'Converse',  'name' => 'Converse Chuck Taylor All Star', 'price' => 1290000, 'sale_price' => null,
             'description' => 'Biểu tượng sneaker bất hủ. Canvas cao cổ kinh điển phù hợp mọi phong cách.',
             'sizes' => ['36','37','38','39','40','41','42'], 'colors' => ['Trắng','Đen','Đỏ','Xanh Navy'], 'stock' => 80,
             'images' => [
                 'https://images.unsplash.com/photo-1463100099107-aa0980c362e6?w=600&auto=format&fit=crop&q=80',
                 'https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=600&auto=format&fit=crop&q=80',
             ]],

            ['category_slug' => 'giay-sneaker', 'brand' => 'Vans',      'name' => 'Vans Old Skool',               'price' => 1490000, 'sale_price' => 1190000,
             'description' => 'Sneaker skateboarding huyền thoại. Upper suede và canvas với sọc Jazz đặc trưng.',
             'sizes' => ['36','37','38','39','40','41'], 'colors' => ['Đen/Trắng','Trắng','Navy'], 'stock' => 60,
             'images' => [
                 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=600&auto=format&fit=crop&q=80',
                 'https://images.unsplash.com/photo-1463100099107-aa0980c362e6?w=600&auto=format&fit=crop&q=80',
             ]],

            ['category_slug' => 'giay-sneaker', 'brand' => 'Adidas',    'name' => 'Adidas Stan Smith',            'price' => 1890000, 'sale_price' => null,
             'description' => 'Thiết kế tối giản của Stan Smith đã trở thành biểu tượng thời trang đường phố toàn cầu.',
             'sizes' => ['37','38','39','40','41','42'], 'colors' => ['Trắng/Xanh Lá','Trắng/Đen'], 'stock' => 45,
             'images' => [
                 'https://images.unsplash.com/photo-1587563871167-1ee9c731aefb?w=600&auto=format&fit=crop&q=80',
                 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=600&auto=format&fit=crop&q=80',
             ]],

            ['category_slug' => 'giay-sneaker', 'brand' => 'Nike',      'name' => 'Nike Air Force 1 Low',         'price' => 2490000, 'sale_price' => null,
             'description' => 'Sneaker biểu tượng của Nike ra đời từ 1982. Thiết kế đơn giản nhưng luôn hợp thời.',
             'sizes' => ['38','39','40','41','42','43'], 'colors' => ['Trắng','Đen','Trắng/Đỏ'], 'stock' => 55,
             'images' => [
                 'https://images.unsplash.com/photo-1600269452121-4f2416e55c28?w=600&auto=format&fit=crop&q=80',
                 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&auto=format&fit=crop&q=80',
             ]],

            // ── Giày Cao Gót ────────────────────────────────────────
            ['category_slug' => 'giay-cao-got', 'brand' => 'Nine West', 'name' => 'Nine West Pump Stiletto 7cm',  'price' => 1590000, 'sale_price' => 1290000,
             'description' => 'Giày cao gót stiletto thanh lịch, mũi nhọn. Phù hợp cho tiệc tối và sự kiện quan trọng.',
             'sizes' => ['35','36','37','38','39'], 'colors' => ['Đen','Nude','Đỏ'], 'stock' => 30,
             'images' => [
                 'https://images.unsplash.com/photo-1515347619252-60a4bf4fff4f?w=600&auto=format&fit=crop&q=80',
                 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=600&auto=format&fit=crop&q=80',
             ]],

            ['category_slug' => 'giay-cao-got', 'brand' => 'Aldo',      'name' => 'Aldo Block Heel Ankle Strap',  'price' => 1390000, 'sale_price' => null,
             'description' => 'Cao gót block heel ổn định, dây cổ chân. Thoải mái hơn stiletto mà vẫn thời trang.',
             'sizes' => ['35','36','37','38','39','40'], 'colors' => ['Be','Đen','Trắng'], 'stock' => 25,
             'images' => [
                 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=600&auto=format&fit=crop&q=80',
                 'https://images.unsplash.com/photo-1515347619252-60a4bf4fff4f?w=600&auto=format&fit=crop&q=80',
             ]],

            // ── Dép & Sandal ────────────────────────────────────────
            ['category_slug' => 'dep-sandal', 'brand' => 'Havaianas',   'name' => 'Havaianas Brasil Logo',         'price' => 390000, 'sale_price' => null,
             'description' => 'Dép xỏ ngón Havaianas Brazil chính hãng. Nhẹ, bền, chống nước, màu sắc đa dạng.',
             'sizes' => ['36','37','38','39','40','41','42'], 'colors' => ['Xanh','Đỏ','Vàng','Hồng','Đen'], 'stock' => 100,
             'images' => [
                 'https://images.unsplash.com/photo-1561861422-a549073e547a?w=600&auto=format&fit=crop&q=80',
                 'https://images.unsplash.com/photo-1512374382149-233c42b6a83b?w=600&auto=format&fit=crop&q=80',
             ]],

            ['category_slug' => 'dep-sandal', 'brand' => 'Birkenstock', 'name' => 'Birkenstock Arizona Soft',      'price' => 2890000, 'sale_price' => 2390000,
             'description' => 'Sandal Birkenstock với đế cork định hình theo bàn chân. Hỗ trợ vòm chân xuất sắc.',
             'sizes' => ['36','37','38','39','40','41','42'], 'colors' => ['Nâu','Đen','Trắng'], 'stock' => 22,
             'images' => [
                 'https://images.unsplash.com/photo-1583248369069-9d91f1640fe6?w=600&auto=format&fit=crop&q=80',
                 'https://images.unsplash.com/photo-1512374382149-233c42b6a83b?w=600&auto=format&fit=crop&q=80',
             ]],

            // ── Giày Công Sở ────────────────────────────────────────
            ['category_slug' => 'giay-cong-so', 'brand' => 'Clarks',    'name' => 'Clarks Un Aldric Lace Oxford',  'price' => 2190000, 'sale_price' => null,
             'description' => 'Oxford buộc dây Clarks làm từ da thật. Thiết kế lịch sự phù hợp môi trường công sở.',
             'sizes' => ['39','40','41','42','43','44'], 'colors' => ['Nâu','Đen'], 'stock' => 18,
             'images' => [
                 'https://images.unsplash.com/photo-1614252369475-531eba835eb1?w=600&auto=format&fit=crop&q=80',
                 'https://images.unsplash.com/photo-1533867617858-e7b97e060509?w=600&auto=format&fit=crop&q=80',
             ]],

            ['category_slug' => 'giay-cong-so', 'brand' => 'Ecco',      'name' => 'ECCO Fusion Derby',             'price' => 3490000, 'sale_price' => 2990000,
             'description' => 'Derby da cao cấp của ECCO với công nghệ FLUIDFORM trực tiếp đế. Thoải mái cả ngày làm việc.',
             'sizes' => ['40','41','42','43','44'], 'colors' => ['Đen','Nâu Cognac'], 'stock' => 12,
             'images' => [
                 'https://images.unsplash.com/photo-1533867617858-e7b97e060509?w=600&auto=format&fit=crop&q=80',
                 'https://images.unsplash.com/photo-1614252369475-531eba835eb1?w=600&auto=format&fit=crop&q=80',
             ]],
        ];
        foreach ($products as $data) {
            $catId = $catMap[$data['category_slug']] ?? null;
            if (!$catId) continue;

            $name = $data['name'];
            Product::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => $catId,
                    'name'        => $name,
                    'slug'        => Str::slug($name),
                    'description' => $data['description'],
                    'brand'       => $data['brand'],
                    'price'       => $data['price'],
                    'sale_price'  => $data['sale_price'],
                    'stock'       => $data['stock'],
                    'sizes'       => $data['sizes'],
                    'colors'      => $data['colors'],
                    'images'      => $data['images'],
                    'is_active'   => true,
                ]
            );
        }
    }
}
