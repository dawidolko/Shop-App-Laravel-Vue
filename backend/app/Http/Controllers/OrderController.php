<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Purchase;
use App\Support\Delivery;
use Illuminate\Http\Request;

/** The orders of the signed-in user, the newest first, and the ways of delivery. */
class OrderController extends Controller
{
    private const SHOWN = 50;

    public function index(Request $request)
    {
        return $request->user()->orders()->with(['purchases.product', 'shipping'])->latest()->latest('id')->limit(self::SHOWN)->get()
            ->map(fn (Order $order) => $this->shown($order, $request));
    }

    /** Someone else's order answers like one that does not exist. */
    public function show(Request $request, string $id)
    {
        return $this->shown($request->user()->orders()->with(['purchases.product', 'shipping'])->findOrFail($id), $request);
    }

    public function delivery()
    {
        return Delivery::all();
    }

    /** "sample" marks the order a guest of the demo starts with: it is older than the guest. */
    private function shown(Order $order, Request $request): array
    {
        $products = round($order->purchases->sum(fn (Purchase $line) => $line->price * $line->quantity), 2);

        return [
            'id' => $order->id,
            'created_at' => $order->created_at,
            'delivery' => Delivery::name($order->delivery),
            'delivery_price' => $order->delivery_price,
            'products_price' => $products,
            'total' => round($products + $order->delivery_price, 2),
            'sample' => config('demo.enabled') && $order->created_at < $request->user()->created_at,
            'shipping' => $order->shipping?->only(['first_name', 'last_name', 'address', 'city', 'state', 'postal_code', 'country', 'phone']),
            'lines' => $order->purchases->map(fn (Purchase $line) => ['product' => $line->product, 'quantity' => $line->quantity, 'price' => (float) $line->price]),
        ];
    }
}
