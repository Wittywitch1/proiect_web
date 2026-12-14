<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('name', 150);
            $table->string('category', 50);
            $table->decimal('price', 10, 2);
            $table->integer('quantity');
            $table->string('image_url', 255);
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'name',
                'category',
                'price',
                'quantity',
                'image_url'
            ]);
        });
    }
};