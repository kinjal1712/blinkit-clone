<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\ProductVariant;

use Illuminate\Support\Str;

use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;

class ProductsImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        foreach($rows as $index => $row)
        {
            if($index == 0)
            {
                continue;
            }

            $category =
            Category::firstOrCreate(
            [
                'name' => trim($row[5])
            ],
            [
                'slug' => Str::slug($row[5]),
                'image' => 'default.jpg'
            ]);

            $subcategory = null;

            if(!empty($row[6]))
            {
                $subcategory =
                Subcategory::firstOrCreate(
                [
                    'name' => trim($row[6]),
                    'category_id' => $category->id
                ],
                [
                    'slug' => Str::slug($row[6]),
                    'image' => 'default.jpg'
                ]);
            }

            $product =
            Product::firstOrCreate(
            [
                'slug' => trim($row[2])
            ],
            [
                'category_id' => $category->id,
                'subcategory_id' => $subcategory?->id,

                'name' => trim($row[1]),
                'image' => basename($row[10]),
                'description' => $row[7] ?? '',
                'slug' => trim($row[2]),
                'sku' => $row[3] ?? null,
                'brand' => $row[4] ?? null,
                'short_description' => '',
                'video' => $row[11] ?? null,
                'tags' => $row[8] ?? null,
                'status' => $row[9] ?? 1
            ]);

            ProductVariant::create([
                'product_id' => $product->id,

                'label' => $row[12] ?? 'Default',

                'price' => $row[13] ?? 0,

                'stock' => 100,

                'discount_percentage' => $row[14] ?? null,

                'discounted_price' => $row[15] ?? null,

                'is_offer_active' =>
                strtolower(trim($row[16] ?? 'no'))
                == 'yes'
                ? 1
                : 0
            ]);
        }
    }
}