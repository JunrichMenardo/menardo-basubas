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
            $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
            $table->string('brand');
            $table->string('name');
            $table->string('model')->nullable();
            $table->string('color')->nullable();
            $table->string('category');
            $table->decimal('price', 10, 2);
            $table->json('sizes')->nullable();
            $table->integer('stock')->default(0);
            $table->string('image_url')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['brand', 'name', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
