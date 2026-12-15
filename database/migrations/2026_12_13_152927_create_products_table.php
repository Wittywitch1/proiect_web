<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('category', 50);
            $table->decimal('price', 10, 2);
            $table->integer('quantity');
            $table->string('image_url', 255);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};