<?php

namespace App\Actions;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Support\Delivery;
use Closure;
use Illuminate\Support\Facades\DB;

/**
 * Turns the basket of a user into an order at the prices of the shop, all or
 * nothing. The first statement locks the user, so two clicks at once make one
 * order. $details saves what belongs to the same order, such as the address. In
 * the public demo the stock stays, so one visitor cannot buy the shop empty.
 */
class PlaceOrder
{
    public function __invoke(User $user, string $delivery = Delivery::USUAL, ?Closure $details = null): Order
    {
        return DB::transaction(function () use ($user, $delivery, $details) {
            DB::table('users')->where('id', $user->id)->update(['updated_at' => now()]);
            $items = $user->products()->get();
            abort_if($items->isEmpty(), 400, 'Cart is empty');

            $products = $items->sum(fn (Product $item) => round($item->final_price * $item->pivot->quantity, 2));
            $order = $user->orders()->create(['delivery' => $delivery, 'delivery_price' => Delivery::price($delivery, $products)]);

            foreach ($items as $item) {
                $quantity = $item->pivot->quantity;
                $inStock = Product::whereKey($item->id)->where('stock', '>=', $quantity);
                $sold = config('demo.enabled') ? $inStock->exists() : $inStock->decrement('stock', $quantity);
                abort_unless($sold, 400, "Not enough stock for product {$item->title}");
                $order->purchases()->create(['user_id' => $user->id, 'product_id' => $item->id, 'quantity' => $quantity, 'price' => $item->final_price]);
            }

            if ($details) {
                $details($order);
            }
            $user->products()->detach();

            return $order;
        });
    }
}
