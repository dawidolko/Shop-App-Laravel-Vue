<?php

namespace App\Http\Controllers;

use App\Actions\PlaceOrder;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\BuyCartRequest;
use App\Http\Requests\RemoveFromCartRequest;
use App\Http\Requests\UpdateCartQuantityRequest;
use App\Models\Product;
use App\Support\Delivery;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

/** The basket of the signed-in user and the order made from it. */
class CartController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['message' => 'Not authenticated'], 401);
        }
        $cartItems = $user->products()->withPivot('quantity')->get();

        return response()->json($cartItems, 200);
    }

    public function add(AddToCartRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();

        $productId = $data['product_id'];
        $product = Product::find($productId);

        if ($product->stock == 0) {
            return response()->json(['message' => 'Product out of stock'], 400);
        }

        $inCart = $user->products()->where('product_id', $productId)->first()?->pivot->quantity ?? 0;
        $quantity = $inCart + ($data['quantity'] ?? 1);
        if ($quantity > $product->stock) {
            return response()->json(['message' => 'Cannot add more, stock limit reached'], 400);
        }

        $user->products()->syncWithoutDetaching([$productId => ['quantity' => $quantity]]);

        return response()->json(['message' => 'Added successfully'], 200);
    }

    public function updateQuantity(UpdateCartQuantityRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();

        $productId = $data['product_id'];
        $quantity = $data['quantity'];
        $product = Product::find($productId);

        if ($product->stock == 0) {
            return response()->json(['message' => 'Product out of stock'], 400);
        }

        if ($quantity > $product->stock) {
            return response()->json(['message' => 'Cannot exceed available stock'], 400);
        }

        $existing = $user->products()->where('product_id', $productId)->first();
        if (! $existing) {
            return response()->json(['message' => 'Product not in cart'], 404);
        }

        $user->products()->updateExistingPivot($productId, ['quantity' => $quantity]);

        return response()->json(['message' => 'Quantity updated'], 200);
    }

    public function remove(RemoveFromCartRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();

        $id = $data['product_id'];
        $product = Product::find($id);
        if (! $product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $user->products()->detach($id);

        return response()->json(['message' => 'Item removed successfully'], 200);
    }

    public function buy(BuyCartRequest $request, PlaceOrder $placeOrder)
    {
        $order = $placeOrder($request->user(), $request->validated('delivery') ?? Delivery::USUAL);

        return response()->json(['message' => 'Purchase successful', 'order_id' => $order->id], 200);
    }
}
