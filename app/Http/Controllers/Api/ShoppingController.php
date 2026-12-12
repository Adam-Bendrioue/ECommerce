<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Services\ShoppingService;
use Illuminate\Http\Request;
class ShoppingController extends Controller
{
    public function __construct(private ShoppingService $shop) {}
    public function cart(Request $request)
    {
        $cart=$this->shop->cart($request->user())->load('items.product');
        return response()->json(['cart'=>$cart,'total'=>$cart->getTotalPrice()]);
    }
    public function add(Request $request)
    {
        $data=$request->validate(['product_id'=>'required|exists:products,id','quantity'=>'required|integer|min:1|max:99']);
        $this->shop->add($request->user(),$data['product_id'],$data['quantity']);
        return $this->cart($request);
    }
    public function update(Request $request,int $item)
    {
        $data=$request->validate(['quantity'=>'required|integer|min:1|max:99']);
        $this->shop->update($request->user(),$item,$data['quantity']);
        return $this->cart($request);
    }
    public function remove(Request $request,int $item) { $this->shop->remove($request->user(),$item); return $this->cart($request); }
    public function clear(Request $request) { $this->shop->clear($request->user()); return $this->cart($request); }
    public function orders(Request $request) { return response()->json($request->user()->orders()->with('items')->latest('id')->get()); }
    public function order(Request $request,int $order) { return response()->json($request->user()->orders()->with('items')->findOrFail($order)); }
    public function checkout(Request $request) { return response()->json($this->shop->checkout($request->user())->load('items'),201); }
}
