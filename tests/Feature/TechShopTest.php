<?php

namespace Tests\Feature;
use App\Models\{User,Category,Product};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class TechShopTest extends TestCase
{
    use RefreshDatabase;
    public function test_catalogue_and_checkout(): void
    {
        $product=Product::factory()->create(['price'=>120.50]);
        $user=User::factory()->create();
        $this->get('/products')->assertOk()->assertSee($product->name);
        $this->actingAs($user)->post('/cart/add',['product_id'=>$product->id,'quantity'=>2])->assertRedirect();
        $this->assertDatabaseHas('cart_items',['product_id'=>$product->id,'quantity'=>2]);
        $this->post('/orders')->assertRedirect();
        $this->assertDatabaseHas('orders',['user_id'=>$user->id,'total'=>241]);
        $this->assertDatabaseHas('order_items',['product_name'=>$product->name,'quantity'=>2]);
        $this->assertDatabaseCount('cart_items',0);
    }
    public function test_guest_cannot_access_api(): void { $this->getJson('/api/products')->assertUnauthorized(); }
    public function test_api_token_and_authorization(): void
    {
        $product=Product::factory()->create();
        $response=$this->postJson('/api/register',['name'=>'Test','email'=>'test@ecommerce.test','password'=>'Password123!','password_confirmation'=>'Password123!'])->assertCreated();
        $token=$response->json('token');
        $this->withToken($token)->getJson('/api/products')->assertOk();
        $this->withToken($token)->deleteJson('/api/products/'.$product->id)->assertForbidden();
        $this->withToken($token)->postJson('/api/logout')->assertOk();
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/products')->assertUnauthorized();
    }
    public function test_client_cannot_edit_another_cart(): void
    {
        $product=Product::factory()->create();
        $owner=User::factory()->create();
        $item=$owner->cart()->create()->items()->create(['product_id'=>$product->id,'quantity'=>1]);
        $this->actingAs(User::factory()->create())->patch('/cart/'.$item->id,['quantity'=>3])->assertNotFound();
        $this->assertDatabaseHas('cart_items',['id'=>$item->id,'quantity'=>1]);
    }
    public function test_admin_can_create_product(): void
    {
        $admin=User::factory()->create(); $admin->role='admin'; $admin->save();
        $category=Category::factory()->create();
        $this->actingAs($admin)->post('/products',['name'=>'Test produit','price'=>99,'category_id'=>$category->id])->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products',['name'=>'Test produit']);
    }
    public function test_catalogue_seed_and_category_page(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $this->assertDatabaseCount('categories',10);
        $this->assertDatabaseCount('products',30);
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $this->assertDatabaseCount('products',30);
        $category = Category::where('name','Smartphones · Samsung')->firstOrFail();
        $this->get(route('categories.products',$category))->assertOk()->assertSee('Samsung Galaxy S24')->assertDontSee('MacBook Air M2');
        $this->get('/products?family=Montres')->assertOk()->assertSee('Apple Watch Series 9')->assertDontSee('Samsung Galaxy S24');
    }
}
