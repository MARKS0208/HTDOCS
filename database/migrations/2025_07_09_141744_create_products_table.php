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
            $table->id();
            $table->string('product_name');
            $table->string('garment_category_id');
            $table->string('type_of_fabric_id');
            $table->string('clothing_part');
            $table->string('description');
            $table->boolean('size_small')->default(false);
            $table->boolean('size_medium')->default(false);
            $table->boolean('size_large')->default(false);
            $table->boolean('size_extra_large')->default(false);
            $table->decimal('price', 10, 2);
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
