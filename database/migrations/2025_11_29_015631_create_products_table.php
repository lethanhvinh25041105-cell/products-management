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
           $table->string('name', 255);
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->float('price', 11);
            $table->float('sale_price', 11)->nullable();
            $table->text('images')->nullable();
            $table->tinyInteger('status')->default(1)->comment('0: ẩn, 1: hiện');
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
