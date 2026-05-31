<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('brand')->nullable();
            $table->decimal('price', 15, 2);
            $table->decimal('sale_price', 15, 2)->nullable();
            $table->unsignedInteger('stock')->default(0);
            $table->json('sizes')->nullable();        // ["38","39","40","41","42"]
            $table->json('colors')->nullable();       // ["Đen","Trắng","Đỏ"]
            $table->json('images')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Thêm cột tsvector cho PostgreSQL Full Text Search
        // Kết hợp name (weight A), brand (weight B), description (weight C)
        DB::statement("
            ALTER TABLE products
            ADD COLUMN search_vector tsvector
            GENERATED ALWAYS AS (
                setweight(to_tsvector('simple', coalesce(name, '')), 'A') ||
                setweight(to_tsvector('simple', coalesce(brand, '')), 'B') ||
                setweight(to_tsvector('simple', coalesce(description, '')), 'C')
            ) STORED
        ");

        // GIN index để tăng tốc full text search
        DB::statement('CREATE INDEX products_search_vector_idx ON products USING GIN(search_vector)');
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
