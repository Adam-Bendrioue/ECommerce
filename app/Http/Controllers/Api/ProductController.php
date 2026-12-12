<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
class ProductController extends Controller
{
    public function index() { return response()->json(Product::with('category')->get()); }
    public function show(Product $product) { return response()->json($product->load('category')); }
    public function store(Request $request)
    {
        Gate::authorize('create',Product::class);
        return response()->json(Product::create($this->validated($request)),201);
    }
    public function update(Request $request,Product $product)
    {
        Gate::authorize('update',$product);
        $product->update($this->validated($request));
        return response()->json($product);
    }
    public function destroy(Product $product)
    {
        Gate::authorize('delete',$product);
        $product->delete();
        return response()->json(['message'=>'Produit supprimé.']);
    }
    private function validated(Request $request): array
    {
        return $request->validate(['name'=>'required|string|max:255','description'=>'nullable|string','price'=>'required|numeric|min:0|max:99999999.99','stock'=>'nullable|integer|min:0|max:1000000','compare_at_price'=>'nullable|numeric|gt:price|max:99999999.99','category_id'=>'required|exists:categories,id','image'=>['nullable','string',Rule::in(array_keys(json_decode(file_get_contents(public_path('images/products/sources.json')), true)))]]);
    }
}
