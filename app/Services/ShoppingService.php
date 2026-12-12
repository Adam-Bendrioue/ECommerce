<?php

namespace App\Services;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class ShoppingService
{
    public function cart(User $user): Cart { return $user->cart()->firstOrCreate([]); }
    private function lockedCart(User $user): Cart
    {
        User::whereKey($user->id)->lockForUpdate()->firstOrFail();
        return $this->cart($user);
    }
    public function add(User $user, int $productId, int $quantity): void
    {
        DB::transaction(function () use ($user,$productId,$quantity) {
            $cart = $this->lockedCart($user);
            $product = Product::whereKey($productId)->lockForUpdate()->firstOrFail();
            $item = $cart->items()->firstOrNew(['product_id'=>$productId]);
            $newQuantity = ($item->quantity ?? 0) + $quantity;
            if ($newQuantity > 99) throw ValidationException::withMessages(['quantity'=>'Maximum 99 articles par produit.']);
            $this->checkStock($product, $newQuantity);
            $item->quantity = $newQuantity;
            $item->save();
        });
    }
    public function update(User $user, int $itemId, int $quantity): void
    {
        DB::transaction(function () use ($user,$itemId,$quantity) {
            $item=$this->lockedCart($user)->items()->findOrFail($itemId);
            $product=Product::whereKey($item->product_id)->lockForUpdate()->firstOrFail();
            $this->checkStock($product,$quantity);
            $item->update(['quantity'=>$quantity]);
        });
    }
    public function remove(User $user, int $itemId): void
    {
        DB::transaction(fn () => $this->lockedCart($user)->items()->findOrFail($itemId)->delete());
    }
    public function clear(User $user): void
    {
        DB::transaction(fn () => $this->lockedCart($user)->items()->delete());
    }
    private function checkStock(Product $product, int $quantity): void {
        if ($product->stock !== null && $quantity > $product->stock) {
            throw ValidationException::withMessages(['quantity'=>'Stock insuffisant : '.$product->name]);
        }
    }
    public function checkout(User $user): Order
    {
        return DB::transaction(function () use ($user) {
            $cart = $this->lockedCart($user);
            $items = $cart->items()->orderBy('product_id')->get();
            foreach ($items as $item) {
                $product=Product::whereKey($item->product_id)->lockForUpdate()->firstOrFail();
                $this->checkStock($product,$item->quantity);
                $item->setRelation('product',$product);
            }
            if ($items->isEmpty()) throw ValidationException::withMessages(['cart'=>'Le panier est vide.']);
            $totalCents = $items->sum(fn ($item) => (int)round((float)$item->product->price * 100) * $item->quantity);
            $order = $user->orders()->create(['total'=>$totalCents / 100,'status'=>'pending']);
            foreach ($items as $item) {
                if ($item->product->stock !== null) $item->product->decrement('stock',$item->quantity);
                $order->items()->create(['product_id'=>$item->product_id,'product_name'=>$item->product->name,'quantity'=>$item->quantity,'price'=>$item->product->price]);
            }
            $cart->items()->delete();
            return $order;
        });
    }
}
