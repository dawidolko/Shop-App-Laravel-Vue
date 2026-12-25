<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Orders. Until now an order was only a set of purchases saved at the same
 * moment; those older sets become orders here, without a way of delivery, because
 * nobody was asked for one.
 */
return new class extends Migration
{
    private const PARTS = ['purchases', 'shipping_details'];

    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('delivery', 20)->nullable();
            $table->decimal('delivery_price', 8, 2)->default(0);
            $table->timestamps();
        });
        foreach (self::PARTS as $part) {
            Schema::table($part, fn (Blueprint $table) => $table->foreignId('order_id')->nullable()->constrained()->cascadeOnDelete());
        }

        foreach (DB::table('purchases')->select('user_id', 'created_at')->distinct()->orderBy('created_at')->get() as $old) {
            $order = DB::table('orders')->insertGetId(['user_id' => $old->user_id, 'created_at' => $old->created_at, 'updated_at' => $old->created_at]);
            foreach (self::PARTS as $part) {
                DB::table($part)->where('user_id', $old->user_id)->where('created_at', $old->created_at)->update(['order_id' => $order]);
            }
        }
    }

    public function down(): void
    {
        foreach (self::PARTS as $part) {
            Schema::table($part, fn (Blueprint $table) => $table->dropConstrainedForeignId('order_id'));
        }
        Schema::dropIfExists('orders');
    }
};
