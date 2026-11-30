<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\category;
class ShopController extends Controller
{
   public function index(Request $request){
    $categorySlug = $request->query('category');
    $searchQuery = trim((string) $request->query('q', ''));
    $productsQuery = Product::with('category', 'img');

    if ($categorySlug) {
       $productsQuery->whereHas('category', fn ($query) => $query->where('slug', $categorySlug));
    }

    if ($searchQuery !== '') {
       $productsQuery->where(function ($query) use ($searchQuery) {
          $query->where('name', 'like', '%' . $searchQuery . '%')
             ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery->where('name', 'like', '%' . $searchQuery . '%'));
       });
    }

    $products = $productsQuery->paginate(4)->withQueryString();
    $featuredProducts = Product::with('category', 'img')->latest()->take(8)->get();
    $categories = category::query()
       ->whereHas('product')
       ->withCount('product')
       ->orderBy('id')
       ->take(4)
       ->get();
    $categories->load([
       'product' => fn ($query) => $query->with('img')->latest()->limit(1),
    ]);

    return view('shop.pages.index', compact('products', 'featuredProducts', 'categories', 'categorySlug', 'searchQuery'));
   }
   public function product_details($id){
    $product = Product::with('category','img')->find($id);
   return view('shop.pages.details', compact('product'));
   }

 public function add_to_cart($id){
      $products = Product::with('category','img')->where('id', $id)->get();
   return view('shop.pages.addToCart', compact('products'));
 }
  public function add_to_wishlist($id){
     Product::findOrFail($id);

     $wishlist = $this->wishlistIds();
     if (!in_array((int) $id, $wishlist, true)) {
        $wishlist[] = (int) $id;
        session(['wishlist' => $wishlist]);
     }

     return redirect()->route('wishlist.index');
  }

  public function wishlist(){
     $wishlist = $this->wishlistIds();
     $products = $wishlist === []
        ? collect()
        : Product::with('category', 'img')->whereIn('id', $wishlist)->get();

     return view('shop.pages.Wishlist', compact('products'));
  }

  public function remove_from_wishlist(Product $product){
     $wishlist = array_values(array_diff($this->wishlistIds(), [$product->id]));
     session(['wishlist' => $wishlist]);

     return redirect()->route('wishlist.index');
  }

  private function wishlistIds(): array
  {
     return array_values(array_unique(array_filter(
        session('wishlist', []),
        fn ($id) => is_numeric($id) && (int) $id > 0
     )));
 }

   public function contact(){
    return view('shop.pages.contact');
   }
}
