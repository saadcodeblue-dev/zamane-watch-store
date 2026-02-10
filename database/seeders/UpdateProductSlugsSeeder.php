<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class UpdateProductSlugsSeeder extends Seeder
{
    public function run()
    {
        $products = Product::all();
        
        foreach ($products as $product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->model);
                $product->save();
                echo "Updated slug for {$product->model}: {$product->slug}\n";
            }
        }
        
        echo "All product slugs updated!\n";
    }
}
