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
        Schema::create('books', function (Blueprint $table) {
            $table->id(); // 主キー
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title'); // タイトル
            $table->string('author'); // 著者
            $table->string('isbn')->unique(); // ISBN（重複不可）
            $table->date('published_at')->nullable();// 出版日（空っぽでもOK）
            $table->text('description')->nullable(); // 説明（空っぽでもOK）
            $table->string('image_url')->nullable(); // 画像URL（空っぽでもOK）
            $table->timestamps(); // 登録日時・更新日時
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
