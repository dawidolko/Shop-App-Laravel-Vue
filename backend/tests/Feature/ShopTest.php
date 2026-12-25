<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\User;
use Database\Seeders\ProductsTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** The catalogue, the basket and an order. */
class ShopTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ProductsTableSeeder::class);
        $this->user = User::factory()->create();
    }

    public function test_the_catalogue_answers_by_category_brand_and_words(): void
    {
        $this->getJson('/api/products')->assertOk()->assertJsonCount(30);
        $this->getJson('/api/products/categories')->assertOk()->assertJsonCount(6);
        $this->getJson('/api/products/category/laptops')->assertOk()->assertJsonCount(5);
        $this->getJson('/api/products/brands/smartphones')->assertOk()->assertJsonCount(4);
        $this->getJson('/api/products/brand/Apple')->assertOk()->assertJsonCount(3);
        $this->getJson('/api/products/search?query=macaroni')->assertOk()->assertJsonCount(1)->assertJsonPath('0.id', 22);
        $this->getJson('/api/products/1')->assertOk()->assertJsonPath('final_price', 477.85);
        $this->getJson('/api/products/999')->assertNotFound();
    }

    public function test_every_product_has_its_picture_files(): void
    {
        foreach (Product::all() as $product) {
            foreach ([$product->thumbnail, ...$product->images] as $path) {
                $this->assertFileExists(storage_path('app/public/'.basename($path)));
            }
        }
    }

    public function test_the_basket_adds_the_chosen_number_and_stops_at_the_stock(): void
    {
        $this->actingAs($this->user);
        $this->postJson('/api/cart/add', ['product_id' => 1, 'quantity' => 3])->assertOk();
        $this->postJson('/api/cart/add', ['product_id' => 1])->assertOk();
        $this->getJson('/api/cart')->assertOk()->assertJsonPath('0.pivot.quantity', 4);

        $this->postJson('/api/cart/add', ['product_id' => 1, 'quantity' => 91])->assertStatus(400);
        $this->postJson('/api/cart/add', ['product_id' => 1, 'quantity' => -5])->assertUnprocessable();
        $this->postJson('/api/cart/update-quantity', ['product_id' => 1, 'quantity' => 95])->assertStatus(400);
        $this->postJson('/api/cart/update-quantity', ['product_id' => 1, 'quantity' => 94])->assertOk();
        $this->deleteJson('/api/cart/1')->assertOk();
        $this->getJson('/api/cart')->assertOk()->assertJsonCount(0);
    }

    public function test_an_order_costs_the_price_of_the_shop_and_happens_once(): void
    {
        $this->actingAs($this->user);
        $this->postJson('/api/cart/add', ['product_id' => 1, 'quantity' => 2, 'price' => 1, 'final_price' => 1])->assertOk();
        $this->postJson('/api/cart/buy', ['price' => 1])->assertOk();

        $this->getJson('/api/purchases')->assertOk()->assertJsonCount(1)->assertJsonPath('0.quantity', 2);
        $this->assertEqualsWithDelta(477.85, (float) Purchase::first()->price, 0.001);
        $this->assertSame(92, Product::find(1)->stock);
        $this->postJson('/api/cart/buy')->assertStatus(400)->assertJsonPath('message', 'Cart is empty');
        $this->assertSame(1, Purchase::count());
    }

    public function test_an_order_over_the_stock_changes_nothing(): void
    {
        $this->actingAs($this->user);
        $this->postJson('/api/cart/add', ['product_id' => 1])->assertOk();
        $this->postJson('/api/cart/add', ['product_id' => 2, 'quantity' => 30])->assertOk();
        Product::find(2)->update(['stock' => 5]);

        $this->postJson('/api/cart/buy')->assertStatus(400);

        $this->assertSame(94, Product::find(1)->stock);
        $this->assertSame(0, Purchase::count());
        $this->assertSame(2, $this->user->products()->count());
    }

    public function test_a_basket_belongs_to_its_owner(): void
    {
        $this->user->products()->attach(1, ['quantity' => 1]);

        $this->actingAs(User::factory()->create())->deleteJson('/api/cart/1');
        $this->getJson('/api/cart')->assertOk()->assertJsonCount(0);

        $this->assertSame(1, $this->user->products()->count());
    }

    public function test_the_checkout_keeps_no_card_number_and_no_security_code(): void
    {
        $this->actingAs($this->user);
        $place = ['address' => 'Street 1', 'city' => 'City', 'state' => 'State', 'postal_code' => '00-001', 'country' => 'PL'];
        $order = [
            'shipping' => ['first_name' => 'A', 'last_name' => 'B', 'phone' => '123456789', ...$place],
            'invoice' => ['company_name' => 'C', 'tax_id' => '1', ...$place],
            'payment' => ['card_number' => '4111111111111234', 'card_holder' => 'A B', 'expiration_date' => '12/40', 'ccv' => '987'],
        ];
        $this->postJson('/api/checkout', $order)->assertStatus(400)->assertJsonPath('message', 'Cart is empty');
        $this->postJson('/api/cart/add', ['product_id' => 1])->assertOk();

        $this->postJson('/api/checkout', $order)->assertOk();

        $kept = json_encode(DB::table('payment_details')->first());
        $this->assertStringContainsString('1234', $kept);
        $this->assertStringNotContainsString('4111111111111234', $kept);
        $this->assertStringNotContainsString('987', $kept);
        $this->assertSame(1, DB::table('shipping_details')->count());
        $this->assertSame(1, Purchase::count());
    }
}
