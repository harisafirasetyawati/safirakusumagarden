<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@safirakusuma.test'],
            ['name' => 'Admin Safira', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        $food = Category::firstOrCreate(
            ['name' => 'Makanan'],
            ['type' => 'food', 'description' => 'Pilihan makanan untuk menemani waktu santai di taman.']
        );
        $snack = Category::firstOrCreate(
            ['name' => 'Snack & Pastry'],
            ['type' => 'food', 'description' => 'Camilan dan pastry untuk teman bersantai.']
        );
        $coffee = Category::firstOrCreate(
            ['name' => 'Coffee'],
            ['type' => 'drink', 'description' => 'Pilihan kopi untuk memulai atau menemani hari.']
        );
        $nonCoffee = Category::firstOrCreate(
            ['name' => 'Non-Coffee'],
            ['type' => 'drink', 'description' => 'Minuman segar tanpa kopi.']
        );

        $items = [
            [$food, 'Garden Rice Bowl', 28000, 'Nasi hangat dengan lauk pilihan dan sayuran, disajikan sebagai menu mengenyangkan untuk waktu makan santai.'],
            [$food, 'Creamy Pasta', 32000, 'Pasta dengan saus creamy lembut dan taburan bumbu, cocok dinikmati saat berkumpul.'],
            [$snack, 'Butter Croissant', 18000, 'Pastry berlapis dengan tekstur renyah di luar dan lembut di bagian dalam.'],
            [$snack, 'Garden Toast', 22000, 'Roti panggang dengan topping pilihan, cocok untuk camilan ringan.'],
            [$coffee, 'Iced Garden Latte', 24000, 'Espresso dan susu dengan rasa seimbang, disajikan dingin untuk suasana santai.'],
            [$coffee, 'Hot Cappuccino', 23000, 'Kopi espresso dengan susu bertekstur lembut dan busa tipis.'],
            [$nonCoffee, 'Matcha Cloud', 25000, 'Minuman matcha creamy dengan rasa teh hijau yang lembut.'],
            [$nonCoffee, 'Lemon Mint Cooler', 20000, 'Minuman lemon segar dengan sentuhan mint untuk menemani hari yang hangat.'],
        ];

        foreach ($items as [$category, $name, $price, $description]) {
            Product::firstOrCreate(
                ['name' => $name],
                ['category_id' => $category->id, 'price' => $price, 'description' => $description, 'is_available' => true]
            );
        }
    }
}
