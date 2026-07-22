<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pricing_rules', function (Blueprint $table) {
    $table->id();
    $table->string('feature_keyword');
    $table->string('category')->nullable(); // e.g. 'auth', 'payments', 'admin'
    $table->decimal('base_price', 10, 2);
    $table->decimal('price_per_complexity_unit', 10, 2)->default(0);
    $table->timestamps();
});;
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricing_rules');
    }
};
