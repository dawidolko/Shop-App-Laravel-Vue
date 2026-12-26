<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\User;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'price',
        'discount_percentage',
        'rating',
        'stock',
        'brand',
        'category',
        'thumbnail',
        'images',
    ];

    protected $appends = ['final_price'];

    protected $casts = [
        'images' => 'array',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_product')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }

    protected function finalPrice(): Attribute
    {
        return Attribute::get(fn () => round($this->price * (1 - $this->discount_percentage / 100), 2));
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }
}
