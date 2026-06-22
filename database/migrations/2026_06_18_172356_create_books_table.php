<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->text('description')->nullable();
            $table->enum('category', ['comic', 'novel', 'story', 'gk', 'quiz', 'journal'])->default('novel');
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('subscription_price', 10, 2)->nullable();
            $table->decimal('shipping_charge', 10, 2)->default(0);
            $table->decimal('weight', 8, 2)->nullable();
            $table->enum('format', ['pdf', 'hardcopy', 'cd'])->default('pdf');
            $table->string('pdf_path')->nullable();
            $table->unsignedInteger('sales_count')->default(0);
            $table->boolean('is_free')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};