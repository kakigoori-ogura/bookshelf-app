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
       Schema::create('book_genre', function (Blueprint $table) {
            // 書籍ID：本が削除されたら、この紐付けも自動削除する
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            // ジャンルID：ジャンルが削除されたら、この紐付けも自動削除する
            $table->foreignId('genre_id')->constrained()->cascadeOnDelete();

            // 複合主キーの設定：同じ本に同じジャンルを2回登録できないようにする
            $table->primary(['book_id', 'genre_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_genre');
    }
};
