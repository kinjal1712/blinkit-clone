<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories=Category::with('subcategories')->latest()->paginate(10);
        return view('categories.index',compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validation=$request->validate([
            'name'=>'required',
            'image'=>'image|max:2048'
        ]);

        $imageName=null;
        if($request->hasFile('image'))
        {
            $imageName=time().'.'.$request->image->extension();

            $request->image->move(
                public_path('categories'),$imageName
            );
        }
        Category::create([
            'name'=>$request->name,
            'slug'=>Str::slug($request->name),
            'image'=>$imageName
        ]);
        return redirect()->route('category.index')->with('success','Category Added');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('categories.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required',
            'image' =>'nullable|image|max:2048'
        ]);
        $imageName=$category->image;
        if($request->hasFile('image'))
        {
            if($category->image)
            {
                $oldImage=public_path('categories/'.$category->image);
                if(file_exists($oldImage))
                {
                    unlink($oldImage);
                }
            }
            $imageName=time().'.'.$request->image->extension();

            $request->image->move(
                public_path('categories'),$imageName
            );
        }
        $category->update([
            'name'=>$request->name,
            'slug'=>Str::slug($request->name),
            'image'=>$imageName
        ]);
        return redirect()->route('category.index')->with('success','category Updated');
    }   

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        if($category->image)
        {
            $path=public_path('categories/'.$category->image);
            if(file_exists($path))
            {
                unlink($path);
            }
        }
        $category->delete();

        return redirect()->route('category.index')->with('success','category Deleted');

    }
}
