<?php

namespace App\Http\Controllers;
use App\Services\ShoppingService;
use Illuminate\Http\Request;
class CartController extends Controller
{
    public function __construct(private ShoppingService $shop) {}
    public function index(Request $request)
    {
        $cart = $this->shop->cart($request->user())->load('items.product.category');
        return view('cart.index', compact('cart'));
    }
    public function add(Request $request)
    {
        $data = $request->validate(['product_id'=>'required|exists:products,id','quantity'=>'required|integer|min:1|max:99']);
        $this->shop->add($request->user(), $data['product_id'], $data['quantity']);
        return back()->with('success','Produit ajouté au panier.');
    }
    public function update(Request $request, int $item)
    {
        $data = $request->validate(['quantity'=>'required|integer|min:1|max:99']);
        $this->shop->update($request->user(), $item, $data['quantity']);
        return back()->with('success','Quantité modifiée.');
    }
    public function remove(Request $request, int $item)
    {
        $this->shop->remove($request->user(), $item);
        return back()->with('success','Article supprimé.');
    }
    public function clear(Request $request)
    {
        $this->shop->clear($request->user());
        return back()->with('success','Panier vidé.');
    }
}
