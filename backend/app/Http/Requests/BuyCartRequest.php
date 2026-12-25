<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The order in one step: only the way of delivery is chosen. */
class BuyCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return ['delivery' => ['sometimes', Rule::in(array_keys(config('shop.delivery')))]];
    }
}
