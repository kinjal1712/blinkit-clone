<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductVariant;
use App\Models\Subcategory;

class FrontendController extends Controller
{
    public function home()
    {
        $categories=Category::with('products.variants')->latest()->get();
        return view('frontend.home',compact('categories'));
    }

    public function productDetails($slug)
    {
        $product = Product::with('category','variants','images')->where('slug',$slug)->firstOrFail();
        $relatedProducts= Product::with('variants')->where('subcategory_id',$product->subcategory_id)
        ->where('id','!=',$product->id)->take(10)->get();
        $relatedProducts1= Product::with('variants')->where('category_id',$product->category_id)
        ->where('subcategory_id','!=',$product->subcategory_id)->where('id','!=','$product->id')->take(10)->get();
        return view('frontend.product-details',compact('product','relatedProducts','relatedProducts1'));
    }

    public function subcategoryProducts($categorySlug,$subcategorySlug)
    {
        $category=Category::where('slug',$categorySlug)->with('subcategories')->firstOrFail();
        $subcategory=Subcategory::where('slug',$subcategorySlug)->with('products.variants')->firstOrFail();
        $products=Product::with('variants')->where('subcategory_id',$subcategory->id)
        ->when(request('stock'),function($query){
            $query->whereHas('variants',function($q)
            {
                $q->where('stock','>',0);
            });
        })->when(request('sort')=='low_to_high',function($query){
            $query->join('product_variants','products.id','=','product_variants.product_id')
            ->orderby('product_variants.price','asc')->select('products.*')->distinct();
        })->when(request('sort')=='high_to_low',function($query){
            $query->join('product_variants','products.id','=','product_variants.product_id')
            ->orderby('product_variants.price','desc')->select('products.*')->distinct();
        })->latest()->get();
        return view('frontend.subcategory-products',compact('category','subcategory','products'));
    }

    public function categoryPage($slug)
    {
        $category = Category::where('slug',$slug)->with('subcategories')->firstOrFail();
        $subcategory= $category->subcategories->first();
        return redirect()->route('subcategory.products',
        [
            $category->slug,
            $subcategory->slug
        ]);
    }

    public function searchPage()
    {
        $recentSearches = session()->get('recent_searches', []);
        return view('frontend.search',compact('recentSearches'));
    }

    public function search(Request $request)
    {
        $search=$request->search;
        if(!$search)
        {
            return response()->json([]);
        }

        $products=Product::with('variants')->where('name','like',"%$search%")->orWhere('brand','like',"%$search%")
        ->orWhere('tags','like',"%$search%")->take(8)->get();

        return response()->json($products);
    }
}
