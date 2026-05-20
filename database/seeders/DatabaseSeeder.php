<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Table;
use App\Models\Category;
use App\Models\Menu;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Admin Paaz 1',
            'email' => 'admin1@paaz.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

      
       

        // Create categories
        $categories = [
    ['name' => 'Makanan', 'image' => 'categories/makanan.jpg'],
    ['name' => 'Cemilan', 'image' => 'categories/cemilan.jpg'],
    ['name' => 'Minuman', 'image' => 'categories/minuman.jpg'],
    ['name' => 'Signature', 'image' => 'categories/signature.jpg'],
    ['name' => 'Mocktail', 'image' => 'categories/mocktail.jpg'],
    ['name' => 'Espresso Based', 'image' => 'categories/espresso.jpg'],
    ['name' => 'Non Coffee', 'image' => 'categories/non-coffee.jpg'],
    ['name' => 'Additional', 'image' => 'categories/additional.jpg'],
];


        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create sample menus
        $menus = [
            // Coffee
             ['name' => 'Nasi Spesial Paaz', 'price' => 30000, 'description' => '', 'category_id' => 1],
    ['name' => 'Nasi Chicken Katsu', 'price' => 32000, 'description' => '', 'category_id' => 1],
    ['name' => 'Nasi Ayam Lalapan', 'price' => 31000, 'description' => '', 'category_id' => 1],
    ['name' => 'Nasi Ayam Geprek', 'price' => 31000, 'description' => '', 'category_id' => 1],
    ['name' => 'Nasi Tuna Crispy', 'price' => 30000, 'description' => '', 'category_id' => 1],
    ['name' => 'Nasi Cakalang Rabe Kuah Gedi', 'price' => 27000, 'description' => '', 'category_id' => 1],
    ['name' => 'Nasi Goreng Seafood', 'price' => 32000, 'description' => '', 'category_id' => 1],
    ['name' => 'Nasi Goreng Cumi Hitam', 'price' => 29000, 'description' => '', 'category_id' => 1],
    ['name' => 'Nasi Goreng Telur', 'price' => 27000, 'description' => '', 'category_id' => 1],
    ['name' => 'Nasi Goreng Ayam', 'price' => 27000, 'description' => '', 'category_id' => 1],
    ['name' => 'Nasi Goreng Cakalang', 'price' => 25000, 'description' => '', 'category_id' => 1],
    ['name' => 'Nasi Goreng Roa', 'price' => 25000, 'description' => '', 'category_id' => 1],
    ['name' => 'Nasi Goreng Kampung', 'price' => 25000, 'description' => '', 'category_id' => 1],
    ['name' => 'Nasi Ayam Goreng', 'price' => 29000, 'description' => '', 'category_id' => 1],
    ['name' => 'Capcay Seafood', 'price' => 32000, 'description' => '', 'category_id' => 1],
    ['name' => 'Capcay Ayam', 'price' => 27000, 'description' => '', 'category_id' => 1],
    ['name' => 'Nasi Gere Kangkung Cah', 'price' => 27000, 'description' => '', 'category_id' => 1],
    ['name' => 'Nasi Nike Kangkung Cah', 'price' => 27000, 'description' => '', 'category_id' => 1],
    ['name' => 'Nasi Telur Dadar', 'price' => 20000, 'description' => '', 'category_id' => 1],
    ['name' => 'Nasi Putih', 'price' => 5000, 'description' => '', 'category_id' => 1],
    ['name' => 'Kwetiau Goreng', 'price' => 28000, 'description' => '', 'category_id' => 1],
    ['name' => 'Kwetiau Kuah', 'price' => 26000, 'description' => '', 'category_id' => 1],
    ['name' => 'Mie Lao-Lao Goreng', 'price' => 28000, 'description' => '', 'category_id' => 1],
    ['name' => 'Mie Lao-Lao Kuah', 'price' => 26000, 'description' => '', 'category_id' => 1],
    ['name' => 'Ifu Mie', 'price' => 30000, 'description' => '', 'category_id' => 1],
    ['name' => 'Mie Goreng Cakalang / Ayam', 'price' => 21000, 'description' => '', 'category_id' => 1],
    ['name' => 'Mie Kuah Cakalang', 'price' => 17000, 'description' => '', 'category_id' => 1],
    ['name' => 'Midal', 'price' => 17000, 'description' => '', 'category_id' => 1],
    ['name' => 'Tinutan', 'price' => 14000, 'description' => '', 'category_id' => 1],
    ['name' => 'Indomie + Telur', 'price' => 15000, 'description' => '', 'category_id' => 1],

    // ======================
    // CEMILAN (ID = 2)
    // ======================
    ['name' => 'Chicken Cheese Ball', 'price' => 30000, 'description' => '', 'category_id' => 2],
    ['name' => 'Ice Cream Toast Paaz', 'price' => 25000, 'description' => '', 'category_id' => 2],
    ['name' => 'Sandwich', 'price' => 25000, 'description' => '', 'category_id' => 2],
    ['name' => 'Mix Platter', 'price' => 25000, 'description' => '', 'category_id' => 2],
    ['name' => 'Roti Bakar Coklat Keju', 'price' => 22000, 'description' => '', 'category_id' => 2],
    ['name' => 'Roti Bakar Coklat', 'price' => 20000, 'description' => '', 'category_id' => 2],
    ['name' => 'Kentang Goreng', 'price' => 22000, 'description' => '', 'category_id' => 2],
    ['name' => 'Pisang Coklat Keju', 'price' => 22000, 'description' => '', 'category_id' => 2],
    ['name' => 'Pisang Goreng', 'price' => 17000, 'description' => '', 'category_id' => 2],
    ['name' => 'Pisang Stik Goreng', 'price' => 17000, 'description' => '', 'category_id' => 2],
    ['name' => 'Pisang Stik Original', 'price' => 18000, 'description' => '', 'category_id' => 2],
    ['name' => 'Ubi Goreng Gulmer', 'price' => 17000, 'description' => '', 'category_id' => 2],
    ['name' => 'Ubi Goreng', 'price' => 15000, 'description' => '', 'category_id' => 2],
    ['name' => 'Tahu Garing', 'price' => 12000, 'description' => '', 'category_id' => 2],
    ['name' => 'Tahu Biasa', 'price' => 2000, 'description' => '', 'category_id' => 2],

    // ======================
    // MINUMAN (ID = 3)
    // ======================
    ['name' => 'Lemon Tea', 'price' => 15000, 'description' => '', 'category_id' => 3],
    ['name' => 'Teh Manis', 'price' => 10000, 'description' => '', 'category_id' => 3],
    ['name' => 'Es Kacang Susu', 'price' => 15000, 'description' => '', 'category_id' => 3],
    ['name' => 'Es Kacang Susu Gulmer', 'price' => 18000, 'description' => '', 'category_id' => 3],
    ['name' => 'Es Alpukat Gulmer', 'price' => 20000, 'description' => '', 'category_id' => 3],
    ['name' => 'Es Brenebon', 'price' => 20000, 'description' => '', 'category_id' => 3],
    ['name' => 'Juice Sirsak', 'price' => 18000, 'description' => '', 'category_id' => 3],
    ['name' => 'Juice Alpokat', 'price' => 18000, 'description' => '', 'category_id' => 3],
    ['name' => 'Juice Mangga', 'price' => 20000, 'description' => '', 'category_id' => 3],
    ['name' => 'Gohu', 'price' => 14000, 'description' => '', 'category_id' => 3],
    ['name' => 'Air Mineral', 'price' => 7000, 'description' => '', 'category_id' => 3],

    // ======================
    // SIGNATURE (ID = 4)
    // ======================
    ['name' => 'Caramel Macchiato (Hot)', 'price' => 25000, 'description' => '', 'category_id' => 4],
    ['name' => 'Caramel Macchiato (Iced)', 'price' => 28000, 'description' => '', 'category_id' => 4],
    ['name' => 'Butterscotch (Hot)', 'price' => 25000, 'description' => '', 'category_id' => 4],
    ['name' => 'Butterscotch (Iced)', 'price' => 27000, 'description' => '', 'category_id' => 4],

    // ======================
    // MOCKTAIL (ID = 5)
    // ======================
    ['name' => 'Sweet Blossom', 'price' => 24000, 'description' => '', 'category_id' => 5],
    ['name' => 'Steccu', 'price' => 22000, 'description' => '', 'category_id' => 5],
    ['name' => 'Lime Kiss', 'price' => 22000, 'description' => '', 'category_id' => 5],

    // ======================
    // ESPRESSO BASED (ID = 6)
    // ======================
    ['name' => 'Americano (Hot)', 'price' => 20000, 'description' => '', 'category_id' => 6],
    ['name' => 'Americano (Iced)', 'price' => 22000, 'description' => '', 'category_id' => 6],
    ['name' => 'Cappuccino (Hot)', 'price' => 24000, 'description' => '', 'category_id' => 6],
    ['name' => 'Cappuccino (Iced)', 'price' => 25000, 'description' => '', 'category_id' => 6],
    ['name' => 'Espresso', 'price' => 17000, 'description' => '', 'category_id' => 6],
    ['name' => 'Brown Sugar', 'price' => 23000, 'description' => '', 'category_id' => 6],
    ['name' => 'Latte', 'price' => 24000, 'description' => '', 'category_id' => 6],
    ['name' => 'Mocha', 'price' => 24000, 'description' => '', 'category_id' => 6],
    ['name' => 'Vanilla', 'price' => 23000, 'description' => '', 'category_id' => 6],
    ['name' => 'Hazelnut', 'price' => 23000, 'description' => '', 'category_id' => 6],
    ['name' => 'Almond', 'price' => 23000, 'description' => '', 'category_id' => 6],
    ['name' => 'Caramel', 'price' => 25000, 'description' => '', 'category_id' => 6],
    ['name' => 'Cinnamon', 'price' => 26000, 'description' => '', 'category_id' => 6],
    ['name' => 'Popcorn', 'price' => 27000, 'description' => '', 'category_id' => 6],
    ['name' => 'Tiramizu', 'price' => 25000, 'description' => '', 'category_id' => 6],
    ['name' => 'Bonbon', 'price' => 18000, 'description' => '', 'category_id' => 6],
    ['name' => 'Spanish', 'price' => 25000, 'description' => '', 'category_id' => 6],

    // ======================
    // NON COFFEE (ID = 7)
    // ======================
    ['name' => 'Chocolate (Hot)', 'price' => 22000, 'description' => '', 'category_id' => 7],
    ['name' => 'Chocolate (Iced)', 'price' => 24000, 'description' => '', 'category_id' => 7],
    ['name' => 'Red Velvet (Hot)', 'price' => 23000, 'description' => '', 'category_id' => 7],
    ['name' => 'Red Velvet (Iced)', 'price' => 25000, 'description' => '', 'category_id' => 7],
    ['name' => 'Taro (Hot)', 'price' => 22000, 'description' => '', 'category_id' => 7],
    ['name' => 'Taro (Iced)', 'price' => 24000, 'description' => '', 'category_id' => 7],
    ['name' => 'Matcha (Hot)', 'price' => 24000, 'description' => '', 'category_id' => 7],
    ['name' => 'Matcha (Iced)', 'price' => 26000, 'description' => '', 'category_id' => 7],
    ['name' => 'Milky Oreo (Iced)', 'price' => 22000, 'description' => '', 'category_id' => 7],
    ['name' => 'Strawberry (Iced)', 'price' => 22000, 'description' => '', 'category_id' => 7],

    // ======================
    // ADDITIONAL (ID = 8)
    // ======================
    ['name' => 'Shoot', 'price' => 5000, 'description' => '', 'category_id' => 8],
    ['name' => 'Cold Foam Vanilla', 'price' => 5000, 'description' => '', 'category_id' => 8],
    ['name' => 'Cold Foam Caramel', 'price' => 5000, 'description' => '', 'category_id' => 8],
    ['name' => 'Cold Foam Chocolate', 'price' => 5000, 'description' => '', 'category_id' => 8],

        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}