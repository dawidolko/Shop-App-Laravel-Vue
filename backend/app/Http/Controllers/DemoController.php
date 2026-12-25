<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Support\Delivery;
use Illuminate\Support\Str;

/**
 * The one-click sign-in of the public demo. Every click makes a guest of its
 * own, so visitors do not meet each other's baskets, with an order from two days
 * ago. The nightly reset deletes the guests. Outside the demo the address does
 * not exist.
 */
class DemoController extends Controller
{
    public function login()
    {
        abort_unless(config('demo.enabled'), 404);

        $guest = User::create(['name' => 'Guest', 'email' => Str::uuid().'@demo.invalid', 'password' => Str::random(48)]);
        $order = $guest->orders()->make(['delivery' => Delivery::USUAL])->forceFill(['created_at' => now()->subDays(2)]);
        $order->save();
        foreach (Product::findMany(array_keys(config('demo.orders'))) as $product) {
            $guest->purchases()->make([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => config("demo.orders.$product->id"),
                'price' => $product->final_price,
            ])->forceFill(['created_at' => now()->subDays(2)])->save();
        }

        return ['user' => $guest, 'token' => $guest->createToken('demo', ['*'], now()->addDay())->plainTextToken];
    }
}
