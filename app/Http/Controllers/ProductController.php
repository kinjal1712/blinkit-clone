<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Productvariant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Imports\ProductsImport;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products=Product::with('category','subcategory','variants')
        ->when(request('search'),function($query){
            $query->where(function($q){
                $q->where('name','like','%'.request('search').'%')
                ->orWhere('brand','like','%'.request('search').'%')
                ->orWhere('tags','like','%'.request('search').'%');
            });
        })
        ->when(request('category'),function($query){
            $query->where('category_id',request('category')
            );
        })
        ->when(request('stock')=="in_stock",function($query){
            $query->whereHas('variants',function($q){
                $q->where('stock','>',0);
            });
        })
        ->when(request('stock')=="out_stock",function($query){
            $query->whereDoesntHave('variants',function($q){
                $q->where('stock','>',0);
            });
        })
        ->when(request()->filled('status'),function($query){
            $query->where('status',request('status'));
        })
        ->latest()->paginate(7);
        $categories=Category::all();

        return view('products.index',compact('products','categories')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories=Category::all();
        return view('products.create',compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated=$request->validate([
            'category_id'=>'required',
            'subcategory_id'=>'nullable',
            'name'=>'required',
            'brand'=>'nullable',
            'description'=>'required',
            'image'=>'required|image|max:2048',
            'gallery.*'=>'required|image|max:2048',
            'video'=>'nullable|file',
            'tags'=>'nullable',
            'status'=>'required',
            'variant_label.*'=>'required',
            'variant_price.*'=>'required|numeric',
            'variant_stock.*'=>'required|integer'
        ]);

        $imageName = null;  

        if($request->hasFile('image'))
        {
            $imageName =
            time().'.'.$request->image->extension();

            $request->image->move(
                public_path('products'),
                $imageName
            );
        }

        $videoName=null;
        if($request->hasFile('video'))
        {
            $videoName=
            time().'.'.$request->video->getClientOriginalName();    

            $request->video->move(
                public_path('products/videos'),$videoName
            );
        }

        $sku='SKU-'.strtoupper(Str::random(8));

        $product = Product::create([
            'category_id'=>$request->category_id,
            'subcategory_id'=>$request->subcategory_id,
            'name'=>$request->name,
            'slug'=>Str::slug($request->name),
            'sku'=>$sku,
            'brand'=>$request->brand,
            'description'=>$request->description,
            'image'=>$imageName,
            'video'=>$videoName,
            'tags'=>$request->tags,
            'status'=>$request->status
        ]);

        if($request->variant_label)
        {
            foreach($request->variant_label as $key => $label)
            {
                $discountPercentage=$request->variant_discount[$key] ?? 0;
                $originalPrice=$request->variant_price[$key];
                $discountedPrice = $originalPrice;

                if($discountPercentage>0)
                {
                    $discountedPrice=$originalPrice-(($originalPrice*$discountPercentage)/100);
                }

                $product->variants()->create([
                    'label'=>$label,
                    'price'=>$originalPrice,
                    'discount_percentage'=>$discountPercentage,
                    'discounted_price'=>$discountedPrice,
                    'is_offer_active'=>isset($request->variant_offer_active[$key]) ? 1 : 0,
                    'stock'=>$request->variant_stock[$key],
                ]);
            }
        }

        if($request->hasFile('gallery'))
        {
            foreach($request->file('gallery') as $galleryImage)
            {
                $galleryName =
                time().'_'.$galleryImage->getClientOriginalName();
                $galleryImage->move(
                    public_path('products/gallery'),
                    $galleryName
                );
                $product->images()->create([
                    'image' => $galleryName
                ]);
            }
        }

        return redirect()->route('product.index')->with('success','Product Added');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories= Category::all();
        $subcategories= Subcategory::where('category_id',$product->category_id)->get();
        return view('products.edit',compact('product','categories','subcategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required',
            'subcategory_id'=>'nullable',
            'name' => 'required',
            'brand'=>'nullable',
            'description' => 'required',
            'image'=>'nullable|image|max:2048',
            'gallery.*' => 'nullable|image|max:2048',
            'video' => 'nullable|file',
            'tags'=>'nullable',
            'status'=>'required',
            'variant_label.*'=>'required',
            'variant_price.*'=>'required|numeric',
            'variant_stock.*'=>'required|integer'
        ]);
        $sku='SKU-'.strtoupper(Str::random(8));
        $videoName=$product->video;
        $imageName = $product->image;

        if($request->hasFile('image'))
        {
            if($product->image)
            {
                $oldImage = public_path('products/'.$product->image);
                if(file_exists($oldImage))
                {
                    unlink($oldImage);
                }
            }

            $imageName = time().'.'.$request->image->extension();

            $request->image->move(
                public_path('products'),$imageName
            );
        }

        if($request->hasFile('video'))
        {
            if($product->video)
            {
                $oldVideo =
                public_path('products/videos/'.$product->video);

                if(file_exists($oldVideo))
                {
                    unlink($oldVideo);
                }
            }

            $videoName =
            time().'.'.$request->video->getClientOriginalName();

            $request->video->move(
                public_path('products/videos'),
                $videoName
            );
        }
        $product->update([
            'category_id' => $request->category_id,
            'subcategory_id'=>$request->subcategory_id,
            'name' => $request->name,
            'slug'=>Str::slug($request->name),
            'sku'=>$sku,
            'brand'=>$request->brand,
            'description' => $request->description,
            'image' => $imageName,
            'video'=>$videoName,
            'tags'=>$request->tags, 
            'status'=>$request->status
        ]);
        $product->variants()->delete();

        if($request->variant_label)
        {
            foreach($request->variant_label as $key => $label)
            {
                $discountPercentage=$request->variant_discount[$key] ?? 0;
                $originalPrice=$request->variant_price[$key];
                $discountedPrice = $originalPrice;

                if($discountPercentage>0)
                {
                    $discountedPrice=$originalPrice-(($originalPrice*$discountPercentage)/100);
                }
                $product->variants()->create([
                    'label'=>$label,
                    'price'=>$originalPrice,
                    'discount_percentage'=>$discountPercentage,
                    'discounted_price'=>$discountedPrice,
                    'is_offer_active'=>isset($request->variant_offer_active[$key]) ? 1 : 0,
                    'stock'=>$request->variant_stock[$key],
                ]);
            }
        }
        return redirect()->route('product.index')->with('success','Product Updated');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if($product->image)
        {
            $path=public_path('products/'.$product->image);
            if(file_exists($path))
            {
                unlink($path);
            }
        }
        $product->delete();

        return redirect()->route('product.index')->with('success','Product Deleted');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file'=>'required|mimes:xlsx,xls'
        ]);
        Excel::import(new ProductsImport,$request->file('file'));
        return back()->with('success','Products Imported SUccessfully');
    }
}
