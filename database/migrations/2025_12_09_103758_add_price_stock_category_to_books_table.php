<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('books', function (Blueprint $table) {

        if (!Schema::hasColumn('books', 'price')) {
            $table->decimal('price', 8, 2)->default(0)->after('author');
        }

        if (!Schema::hasColumn('books', 'stock')) {
            $table->integer('stock')->default(0)->after('price');
        }

        if (!Schema::hasColumn('books', 'book_cate_id')) {
            $table->foreignId('book_cate_id')
                  ->nullable()
                  ->constrained('book_cate')
                  ->nullOnDelete();
        }
    });
}

};
