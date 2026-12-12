<?php

namespace App\Http\Controllers;
use App\Services\ShoppingService;
use Illuminate\Http\Request;
class OrderController extends Controller
{
    public function index(Request $request) { return view('orders.index',['orders'=>$request->user()->orders()->latest('id')->paginate(10)]); }
    public function show(Request $request, int $order) { return view('orders.show',['order'=>$request->user()->orders()->with('items')->findOrFail($order)]); }
    public function store(Request $request, ShoppingService $shop)
    {
        $order = $shop->checkout($request->user());
        return redirect()->route('orders.show',$order)->with('success','Commande enregistrée !');
    }
}
