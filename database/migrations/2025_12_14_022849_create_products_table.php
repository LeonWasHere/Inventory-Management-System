<?php

/**
 * Author: Leon Wasiliew
 * Date: 2025-12-13
 * INET2005
 */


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
            $table->id();

            // Links product to a category using the category ID
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();

            // Describes product information
            $table->string('title');
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->integer('quantity');
            $table->string('sku')->unique();

            
            $table->string('image'); // Stores image filename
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
