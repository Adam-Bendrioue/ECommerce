<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
class FavoriteController extends Controller {
    public function index(Request $request) {
        $products=$request->user()->favorites()->with('category')->withCount('reviews')->withAvg('reviews','rating')->orderBy('products.id')->paginate(12);
        return view('products.favorites',compact('products'));
    }
    public function store(Request $request, Product $product) {
        $request->user()->favorites()->syncWithoutDetaching([$product->id]);
        return back()->with('success','Produit ajouté aux favoris.');
    }
    public function destroy(Request $request, Product $product) {
        $request->user()->favorites()->detach($product->id);
        return back()->with('success','Produit retiré des favoris.');
    }
}
