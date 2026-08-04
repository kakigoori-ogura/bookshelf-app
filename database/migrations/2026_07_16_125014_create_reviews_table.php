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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id(); // 主キー
            // 投稿者：ユーザーが削除されたらレビューも消える設定
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // 対象書籍：本が削除されたらレビューも消える設定
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            // 評価値：1〜5の数値
            $table->unsignedTinyInteger('rating');
            // コメント内容
            $table->text('comment');
            $table->timestamps(); // 投稿日時・更新日時

            // 同じユーザーが同じ本に何度もレビューを書けないように制限する場合
            $table->unique(['user_id', 'book_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
