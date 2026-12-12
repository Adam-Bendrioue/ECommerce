<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
class ReviewController extends Controller {
    public function store(Request $request, Product $product) {
        abort_unless($request->user()->orders()->whereIn('status',['confirmed','shipped'])->whereHas('items',fn($q)=>$q->where('product_id',$product->id))->exists(),403);
        $data=$request->validate(['rating'=>'required|integer|min:1|max:5','comment'=>'nullable|string|max:1000']);
        $product->reviews()->updateOrCreate(['user_id'=>$request->user()->id],$data);
        return back()->with('success','Votre avis a été enregistré.');
    }
}
