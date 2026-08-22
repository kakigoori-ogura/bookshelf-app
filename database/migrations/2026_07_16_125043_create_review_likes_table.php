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
        Schema::create('review_likes', function (Blueprint $table) {
            // いいねしたユーザー：ユーザーが消えたらいいねも消える設定
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // 対象のレビュー：レビューが消えたらいいねも消える設定
            $table->foreignId('review_id')->constrained()->cascadeOnDelete();

            // 複合主キー：同じ人が同じレビューに2回「いいね」できないようにする
            $table->primary(['user_id', 'review_id']);
            $table->timestamps(); // いついいねされたかを記録
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('review_likes');
    }
};
