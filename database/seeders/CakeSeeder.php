<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cake;

class CakeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Lemon Cake
        Cake::create([
            'name' => 'Lemon Blueberry Dream',
            'image_path' => 'images/lemon-blueberry.jpg',
            'price' => 21000.00,
            'description' => 'Zesty lemon sponge infused with juicy wild blueberries and a light citrus glaze.',
            'stock' => 6
        ]);

        // 1. Matcha Green Tea
        Cake::create([
            'name' => 'Matcha Zen Delight',
            'image_path' => 'images/matcha-green-tea.jpg',
            'price' => 24500.00,
            'description' => 'Premium Japanese matcha green tea sponge with a subtly sweet white chocolate buttercream.',
            'stock' => 4
        ]);

        // 3. Red Velvet
        Cake::create([
            'name' => 'Classic Red Velvet',
            'image_path' => 'images/red-velvet.jpg',
            'price' => 23500.00,
            'description' => 'Traditional crimson cocoa sponge layered with a smooth and tangy vanilla cream cheese frosting.',
            'stock' => 5
        ]);

        // 4. Salted Caramel
        Cake::create([
            'name' => 'Salted Caramel Crunch',
            'image_path' => 'images/salted-caramel.jpg',
            'price' => 24000.00,
            'description' => 'Fluffy vanilla sponge filled with house-made salted caramel sauce and crunchy praline bits.',
            'stock' => 4
        ]);

        // 5. Strawberry Shortcake
        Cake::create([
            'name' => 'Strawberry Sunshine Shortcake',
            'image_path' => 'images/strawberry-shortcake.jpg',
            'price' => 22000.00,
            'description' => 'Light, airy sponge cake packed with fresh strawberries and sweet whipped cream.',
            'stock' => 7
        ]);

        // 6. Carrot Cake
        Cake::create([
            'name' => 'Spiced Walnut Carrot Cake',
            'image_path' => 'images/carrot-cake.jpg',
            'price' => 22500.00,
            'description' => 'Moist spiced sponge packed with grated carrots, toasted walnuts, and a hint of cinnamon.',
            'stock' => 5
        ]);

        // 7. Cookies & Cream
        Cake::create([
            'name' => 'Cookies & Cream Explosion',
            'image_path' => 'images/cookies-cream.jpg',
            'price' => 23000.00,
            'description' => 'Dark chocolate sponge layers separated by a thick cookies-and-cream studded filling.',
            'stock' => 9
        ]);

        // 8. Tiramisu Cake
        Cake::create([
            'name' => 'Espresso Tiramisu Elegance',
            'image_path' => 'images/tiramisu.jpg',
            'price' => 26000.00,
            'description' => 'Sponge cake soaked in rich espresso, layered with creamy mascarpone cheese, and dusted with dark cocoa.',
            'stock' => 3
        ]);

        
    }
}
