<?php

namespace App\Http\Controllers;

use App\Actions\PlaceOrder;
use App\Models\InvoiceDetail;
use App\Models\Order;
use App\Models\PaymentDetail;
use App\Models\ShippingDetail;
use App\Support\Delivery;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * The checkout with an address, an invoice and a card. No payment is taken: the
 * card is checked for its form and only its last four digits are kept.
 */
class CheckoutController extends Controller
{
    public function processCheckout(Request $request, PlaceOrder $placeOrder)
    {
        $user = $request->user();

        $data = $request->validate([
            'delivery' => ['sometimes', Rule::in(array_keys(config('shop.delivery')))],
            'shipping.first_name' => 'required|string|max:255',
            'shipping.last_name' => 'required|string|max:255',
            'shipping.address' => 'required|string|max:500',
            'shipping.city' => 'required|string|max:255',
            'shipping.state' => 'required|string|max:255',
            'shipping.postal_code' => ['required', 'regex:/^\d{2}-\d{3}$/'],
            'shipping.country' => 'required|string|max:255',
            'shipping.phone' => 'required|digits:9',
            'invoice.company_name' => 'required|string|max:255',
            'invoice.tax_id' => 'required|string|max:100',
            'invoice.address' => 'required|string|max:500',
            'invoice.city' => 'required|string|max:255',
            'invoice.state' => 'required|string|max:255',
            'invoice.postal_code' => ['required', 'regex:/^\d{2}-\d{3}$/'],
            'invoice.country' => 'required|string|max:255',
            'payment.card_number' => ['required', 'regex:/^\d{16}$/'],
            'payment.card_holder' => 'required|string|max:255',
            'payment.expiration_date' => [
                'required',
                'date_format:m/y',
                function ($attribute, $value, $fail) {
                    $parts = explode('/', $value);
                    if (count($parts) !== 2) {
                        return $fail('The expiration date format is invalid. Use MM/YY.');
                    }
                    [$month, $year] = $parts;
                    $month = (int) $month;
                    $year = (int) $year;
                    $currentYear = (int) date('y');
                    $currentMonth = (int) date('n');
                    if ($year < $currentYear || ($year === $currentYear && $month < $currentMonth)) {
                        return $fail('The expiration date cannot be in the past.');
                    }
                },
            ],
            'payment.ccv' => 'required|digits:3',
        ]);

        $order = $placeOrder($user, $data['delivery'] ?? Delivery::USUAL, function (Order $order) use ($user, $data) {
            ShippingDetail::create(['user_id' => $user->id, 'order_id' => $order->id, ...$data['shipping']]);
            InvoiceDetail::create(['user_id' => $user->id, ...$data['invoice']]);
            PaymentDetail::create([
                'user_id' => $user->id,
                'card_last_four' => substr($data['payment']['card_number'], -4),
                'card_holder' => $data['payment']['card_holder'],
                'expiration_date' => $data['payment']['expiration_date'],
            ]);
        });

        return response()->json(['message' => 'Purchase successful', 'order_id' => $order->id], 200);
    }
}
