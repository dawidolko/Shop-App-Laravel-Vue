<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Database\Seeders\ProductsTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Orders: the way of delivery, its price and the history. */
class OrderTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ProductsTableSeeder::class);
        $this->user = User::factory()->create();
    }

    public function test_delivery_costs_what_the_shop_says_and_nothing_above_the_limit(): void
    {
        $this->getJson('/api/delivery')->assertOk()->assertJsonCount(2)->assertJsonPath('1.key', 'point');
        $this->actingAs($this->user);

        $this->postJson('/api/cart/add', ['product_id' => 17, 'quantity' => 2])->assertOk();
        $small = $this->postJson('/api/cart/buy', ['delivery' => 'point', 'delivery_price' => 0])->assertOk()->json('order_id');
        $this->getJson("/api/orders/$small")->assertOk()
            ->assertJsonPath('delivery', 'Parcel point')->assertJsonPath('delivery_price', 5)
            ->assertJsonPath('products_price', 23.02)->assertJsonPath('total', 28.02)->assertJsonPath('sample', false);

        $this->postJson('/api/cart/add', ['product_id' => 1])->assertOk();
        $large = $this->postJson('/api/cart/buy')->assertOk()->json('order_id');
        $this->getJson('/api/orders')->assertOk()->assertJsonCount(2)
            ->assertJsonPath('0.id', $large)->assertJsonPath('0.delivery_price', 0)->assertJsonPath('0.total', 477.85);
    }

    public function test_an_unknown_way_of_delivery_is_refused_and_the_basket_stays(): void
    {
        $this->actingAs($this->user)->postJson('/api/cart/add', ['product_id' => 1])->assertOk();

        $this->postJson('/api/cart/buy', ['delivery' => 'rocket'])->assertUnprocessable();

        $this->getJson('/api/cart')->assertJsonCount(1);
        $this->assertSame(0, DB::table('orders')->count());
    }

    public function test_an_order_belongs_to_its_owner(): void
    {
        $this->getJson('/api/orders')->assertUnauthorized();
        $this->actingAs($this->user)->postJson('/api/cart/add', ['product_id' => 1])->assertOk();
        $order = $this->postJson('/api/cart/buy')->json('order_id');

        $this->actingAs(User::factory()->create());

        $this->getJson("/api/orders/$order")->assertNotFound();
        $this->getJson('/api/orders')->assertOk()->assertJsonCount(0);
    }

    public function test_a_guest_of_the_demo_starts_with_one_order_marked_as_a_sample(): void
    {
        config(['demo.enabled' => true]);
        $token = $this->postJson('/api/demo/login')->assertOk()->json('token');
        $this->withToken($token)->getJson('/api/orders')->assertOk()->assertJsonCount(1)->assertJsonPath('0.sample', true)->assertJsonCount(3, '0.lines');

        $this->postJson('/api/cart/add', ['product_id' => 5])->assertOk();
        $this->postJson('/api/cart/buy', ['delivery' => 'courier'])->assertOk();

        $this->getJson('/api/orders')->assertJsonCount(2)->assertJsonPath('0.sample', false);
    }

    public function test_purchases_from_before_the_orders_become_orders(): void
    {
        Artisan::call('migrate:rollback', ['--step' => 1]);
        $line = fn (int $product, string $time) => DB::table('purchases')->insert(['user_id' => $this->user->id, 'product_id' => $product, 'quantity' => 1, 'price' => Product::find($product)->final_price, 'created_at' => $time]);
        $line(1, '2025-03-01 10:00:00');
        $line(2, '2025-03-01 10:00:00');
        $line(3, '2025-04-01 10:00:00');

        Artisan::call('migrate');

        $this->actingAs($this->user)->getJson('/api/orders')->assertOk()->assertJsonCount(2)
            ->assertJsonCount(1, '0.lines')->assertJsonCount(2, '1.lines')->assertJsonPath('1.delivery', null);
    }
}
