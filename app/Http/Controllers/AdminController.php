<?php

namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
class AdminController extends Controller
{
    public function index()
    {
        $sales=collect(range(6,0))->map(function ($offset) {
            $day=now()->subDays($offset);
            return ['label'=>$day->format('d/m'),'total'=>(float)Order::whereDate('created_at',$day->toDateString())->whereIn('status',['confirmed','shipped'])->sum('total')];
        });
        return view('admin.dashboard',[
            'products'=>Product::count(),'categories'=>Category::count(),'customers'=>User::where('role','client')->count(),
            'orders'=>Order::with('user')->latest('id')->paginate(12),
            'revenue'=>Order::whereIn('status',['confirmed','shipped'])->sum('total'),
            'outOfStock'=>Product::where('stock',0)->count(),'unknownStock'=>Product::whereNull('stock')->count(),
            'sales'=>$sales,'categoryStats'=>Category::withCount('products')->orderBy('name')->get(),
        ]);
    }
    public function clients() { return view('admin.clients',['clients'=>User::where('role','client')->withCount('orders')->latest('id')->paginate(20)]); }
    public function update(Request $request, Order $order)
    {
        $data=$request->validate(['status'=>'required|in:pending,confirmed,shipped,cancelled']);
        $order->update($data);
        return back()->with('success','Statut mis à jour.');
    }
}
