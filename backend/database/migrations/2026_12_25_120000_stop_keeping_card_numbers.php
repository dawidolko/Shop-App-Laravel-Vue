<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Deletes the card numbers and the security codes the checkout used to save; the last four digits stay. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_details', fn (Blueprint $table) => $table->string('card_last_four', 4)->default(''));
        DB::table('payment_details')->update(['card_last_four' => DB::raw('substr(card_number, -4)')]);
        Schema::table('payment_details', fn (Blueprint $table) => $table->dropColumn(['card_number', 'ccv']));
    }

    public function down(): void
    {
        Schema::table('payment_details', function (Blueprint $table) {
            $table->string('card_number', 20)->default('');
            $table->string('ccv', 4)->default('');
            $table->dropColumn('card_last_four');
        });
    }
};
