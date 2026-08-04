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
        Schema::create('favorites', function (Blueprint $table) {
            // ユーザーID：ユーザーが退会したら、その人のお気に入りデータも消える設定
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // 書籍ID：本が削除されたら、その本に関するお気に入りデータも消える設定
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();

            // 複合主キー：同じユーザーが同じ本を二重にお気に入り登録できないようにする
            $table->primary(['user_id', 'book_id']);
            $table->timestamps(); // いつお気に入りしたかを記録するために追加
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};
