<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsExport implements FromCollection,withHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $rows=collect();
        $products=Product::with([
            'category','subcategory','variants','images'
        ])->get();

        foreach($products as $product)
        {
            foreach($product->variants as $variant)
            {
                $rows->push([
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'sku' => $product->sku,
                    'brand' => $product->brand,
                    'category' => $product->category?->name,
                    'subcategory' => $product->subcategory?->name,
                    'description' => strip_tags($product->description),
                    
                    'tags' => $product->tags,
                    'status' => $product->status,

                    'image' => asset('products/'.$product->image),

                    'video' => $product->video
                        ? asset('products/videos/'.$product->video)
                        : '',

                    'variant_label' => $variant->label,
                    'price' => $variant->price,
                    'discount_percentage' => $variant->discount_percentage,
                    'discounted_price' => $variant->discounted_price,
                    'offer_active' => $variant->is_offer_active ? 'Yes' : 'No',
                    'stock' => $variant->stock,

                    'created_at' => $product->created_at,
                    'updated_at' => $product->updated_at,
                ]);
            }
        }
        return $rows;
    }
    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Slug',
            'SKU',
            'Brand',
            'Category',
            'Subcategory',
            'Description',
            'Tags',
            'Status',
            'Image',
            'Video',
            'Variant',
            'Price',
            'Discount %',
            'Discounted Price',
            'Offer Active',
            'Stock',
            'Created At',
            'Updated At',
        ];
    }
}
