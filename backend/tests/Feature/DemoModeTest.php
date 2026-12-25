<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Database\Seeders\ProductsTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** What the public demo changes (config/demo.php). */
class DemoModeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['demo.enabled' => true]);
        $this->seed(ProductsTableSeeder::class);
    }

    public function test_every_click_makes_a_guest_with_a_past_order(): void
    {
        $first = $this->postJson('/api/demo/login')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow')->json();
        $second = $this->postJson('/api/demo/login')->assertOk()->json();

        $this->assertNotSame($first['user']['id'], $second['user']['id']);
        $this->assertNotEmpty($this->withToken($first['token'])->getJson('/api/purchases')->assertOk()->json());
        $this->travel(2)->days();
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/user')->assertUnauthorized();
    }

    public function test_a_guest_orders_without_personal_data_and_leaves_the_stock(): void
    {
        $token = $this->postJson('/api/demo/login')->json('token');
        $this->withToken($token)->postJson('/api/cart/add', ['product_id' => 1, 'quantity' => 94])->assertOk();

        $this->postJson('/api/cart/buy')->assertOk();

        $this->assertSame(94, Product::find(1)->stock);
    }

    public function test_nothing_personal_can_be_left(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/register', ['name' => 'A', 'email' => 'a@example.com', 'password' => 'secret1', 'password_confirmation' => 'secret1'])->assertForbidden();
        $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password'])->assertForbidden();
        $this->actingAs($user);
        $this->postJson('/api/user/update', ['name' => 'New'])->assertForbidden();
        $this->postJson('/api/checkout', [])->assertForbidden();
        $this->postJson('/api/subscribe', ['email' => 'a@example.com'])->assertForbidden();
        $this->postJson('/api/contact', ['name' => 'A', 'email' => 'a@example.com', 'subject' => 'S', 'message' => 'M'])->assertForbidden();

        $this->assertSame(1, User::count());
        foreach (['subscribes', 'contacts', 'shipping_details', 'invoice_details', 'payment_details'] as $table) {
            $this->assertSame(0, DB::table($table)->count());
        }
    }

    public function test_an_address_opens_twenty_guest_accounts_a_day(): void
    {
        foreach (range(1, 20) as $guest) {
            $this->postJson('/api/demo/login')->assertOk();
            $this->travel(1)->minutes();
        }

        $this->postJson('/api/demo/login')->assertTooManyRequests()->assertJsonPath('message', 'Too many guest accounts from your network today. Come back tomorrow.');
        $this->assertSame(20, User::count());
    }

    public function test_the_demo_shows_only_the_free_pictures(): void
    {
        $credits = file_get_contents(base_path('../CREDITS.md'));
        $shown = json_decode(file_get_contents(base_path('../frontend/src/pictures.json')), true);
        foreach (Product::all() as $product) {
            $this->assertSame(["/products/{$product->id}-cut.webp", "/products/{$product->id}-photo.webp"], $product->images);
            $this->assertSame($product->images[0], $product->thumbnail);
            $this->assertNotEmpty($shown[$product->id]['author']);
            foreach ($product->images as $path) {
                $this->assertFileExists(base_path('../frontend/public'.$path));
                $this->assertStringContainsString('`'.ltrim($path, '/').'`', $credits);
            }
        }
    }

    public function test_the_demo_sign_in_does_not_exist_outside_the_demo(): void
    {
        config(['demo.enabled' => false]);

        $this->postJson('/api/demo/login')->assertNotFound();
        $this->artisan('app:reset-demo')->assertFailed();
    }
}
