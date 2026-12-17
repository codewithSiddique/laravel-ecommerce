<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $electronics = Category::where('slug', 'electronics')->firstOrFail();
        $clothing = Category::where('slug', 'clothing')->firstOrFail();
        $shoes = Category::where('slug', 'shoes')->firstOrFail();
        $accessories = Category::where('slug', 'accessories')->firstOrFail();

      
        product::updateOrcreate(
            ['slug' => 'shoes'],
            [
                'category_id' => $shoes->id,
                'name' => 'Nike Mind 001',
                'description' => 'A Compfortable light weight shoes for daily wear .',
                'price' => 35000,
                'stock' => 20,
                'image' => null,
                'is_active' => true,
            ]
        );

    
    }
}
