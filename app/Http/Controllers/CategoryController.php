<?php

namespace App\Http\Controllers;

use App\Models\category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories= category::all();
      return view('dashboard.pages.categories.index',compact("categories"));
    }

    /**

     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $request->validate([
        "name" => "required||string|min:3|unique:categories,name",
        "slug" => "required||string|min:3|unique:categories,slug",
    ]);
    category::create($request->only('name' , 'slug'));
    return to_route('category.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
       $category = category::find($id);
       $categories = category::all();
        return view('dashboard.pages.categories.index' , compact('category' , 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = $request-> except("_token" , "_method");
             category::find($id)->update($category);
               return to_route('category.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         category::find($id)->delete();
        return to_route('category.index');
    }
}
