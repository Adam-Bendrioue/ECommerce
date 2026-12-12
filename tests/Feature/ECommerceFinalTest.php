<?php
namespace Tests\Feature;
use App\Models\{User,Category,Product};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class ECommerceFinalTest extends TestCase {
    use RefreshDatabase;
    public function test_filter_and_sort(): void {
        $category=Category::factory()->create(['name'=>'Smartphones · Samsung']);
        $low=Product::factory()->create(['category_id'=>$category->id,'name'=>'Test Galaxy A','price'=>100]);
        $high=Product::factory()->create(['category_id'=>$category->id,'name'=>'Test Galaxy B','price'=>200]);
        $this->get('/products?brand=Samsung&min_price=50&max_price=250&sort=price_desc')->assertOk()->assertSeeInOrder([$high->name,$low->name]);
    }
    public function test_favorites_and_stock(): void {
        $product=Product::factory()->create(['stock'=>2,'price'=>100]);
        $user=User::factory()->create();
        $this->actingAs($user)->post(route('favorites.store',$product))->assertRedirect();
        $this->get(route('favorites.index'))->assertOk()->assertSee($product->name);
        $this->post('/cart/add',['product_id'=>$product->id,'quantity'=>3])->assertSessionHasErrors('quantity');
        $this->post('/cart/add',['product_id'=>$product->id,'quantity'=>2])->assertRedirect();
        $this->post('/orders')->assertRedirect();
        $this->assertSame(0,$product->fresh()->stock);
        $this->delete(route('favorites.destroy',$product))->assertRedirect();
        $this->assertDatabaseMissing('favorites',['user_id'=>$user->id,'product_id'=>$product->id]);
    }
    public function test_review_requires_confirmed_purchase(): void {
        $product=Product::factory()->create();$user=User::factory()->create();
        $this->actingAs($user)->post(route('reviews.store',$product),['rating'=>5])->assertForbidden();
        $order=$user->orders()->create(['total'=>$product->price,'status'=>'confirmed']);
        $order->items()->create(['product_id'=>$product->id,'product_name'=>$product->name,'price'=>$product->price,'quantity'=>1]);
        $this->post(route('reviews.store',$product),['rating'=>5,'comment'=>'Très bien'])->assertRedirect();
        $this->assertDatabaseHas('reviews',['product_id'=>$product->id,'user_id'=>$user->id,'rating'=>5]);
        $this->get(route('products.show',$product))->assertOk()->assertSee('Très bien');
        $this->get('/admin')->assertForbidden();
    }
}
