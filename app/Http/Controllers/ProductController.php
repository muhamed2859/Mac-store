<?php

namespace App\Http\Controllers;
// use Illuminate\Support\Facades\Storage;
use App\Http\Requests\ProductRequest;
use App\Models\category;
use App\Models\img;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $products = Product::with('category','img')->get();
        return view('dashboard.pages.products.table' , compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
     $cats = category::all();

        return view('dashboard.pages.products.add' , compact('cats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {

       $product = $request->except('img' , '_token');
      $inserted_product = Product::create($product);
      $product_id = $inserted_product['id'];

       foreach($request->file('img') as $image){
       $img_name = $image->store('images/products' , 'public');

       img::create([
        "imgName" => $img_name,
        "product_id" => $product_id,
       ]);
       }
           return to_route('product.index');
      }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
       $product = Product::find($product->id);
       $imgs = img::where('product_id' , $product->id)->get();
     $cats = category::all();

       return view('dashboard.pages.products.edit' , compact('product' , 'imgs' , 'cats'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Product $product)
{
    $data = $request->except('img', '_token', '_method');
    $product->update($data);

    if ($request->hasFile('img')) {
        foreach ($request->file('img') as $image) {
            $img_name = $image->store('images/products', 'public');

            img::create([
                "imgName"    => $img_name,
                "product_id" => $product->id,
            ]);
        }
    }

    return to_route('product.index');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
       $imgs = img::where('product_id' , $product->id)->pluck('imgName');
       foreach($imgs as $img){
        unlink(storage_path('app/public/'.$img));
       }
       $product->delete();
       return to_route('product.index');
    }
}
