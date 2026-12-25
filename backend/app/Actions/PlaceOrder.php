<?php

namespace App\Actions;

use App\Models\Product;
use App\Models\User;
use Closure;
use Illuminate\Support\Facades\DB;

/**
 * Turns the basket of a user into purchases at the prices of the shop, all or
 * nothing. The first statement locks the user, so two clicks at once make one
 * order. $details saves what belongs to the same order, such as the address. In
 * the public demo the stock stays, so one visitor cannot buy the shop empty.
 */
class PlaceOrder
{
    public function __invoke(User $user, ?Closure $details = null): void
    {
        DB::transaction(function () use ($user, $details) {
            DB::table('users')->where('id', $user->id)->update(['updated_at' => now()]);
            $items = $user->products()->get();
            abort_if($items->isEmpty(), 400, 'Cart is empty');

            foreach ($items as $item) {
                $quantity = $item->pivot->quantity;
                $inStock = Product::whereKey($item->id)->where('stock', '>=', $quantity);
                $sold = config('demo.enabled') ? $inStock->exists() : $inStock->decrement('stock', $quantity);
                abort_unless($sold, 400, "Not enough stock for product {$item->title}");
                $user->purchases()->create(['product_id' => $item->id, 'quantity' => $quantity, 'price' => $item->final_price]);
            }

            $details?->call($this);
            $user->products()->detach();
        });
    }
}
