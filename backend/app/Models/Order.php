<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/** One order: the purchases made together, how they travel and where to. */
class Order extends Model
{
    protected $fillable = ['user_id', 'delivery', 'delivery_price'];

    protected $casts = ['delivery_price' => 'float'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shipping(): HasOne
    {
        return $this->hasOne(ShippingDetail::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }
}
