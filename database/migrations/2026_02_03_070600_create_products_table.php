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
        Schema::create('products', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('brand');
            $table->string('model');
            $table->decimal('price', 15, 2);
            $table->string('image');
            $table->json('gallery')->nullable();
            $table->string('category');
            $table->string('movement');
            $table->text('description');
            $table->json('specs');
            $table->json('features')->nullable();
            $table->string('offer_label')->nullable();
            $table->float('rating')->default(5);
            $table->integer('reviewsCount')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
