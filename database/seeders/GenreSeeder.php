<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 登録したい10個のジャンルリスト
        $genres = [
            '小説',
            'ビジネス',
            '技術書',
            '自己啓発',
            'エッセイ',
            '歴史',
            '科学',
            '芸術',
            '料理',
            '旅行',
        ];

        // 1つずつ firstOrCreate で重複チェックしながら登録する
        foreach ($genres as $name) {
            Genre::firstOrCreate(
                ['name' => $name] // name が重複していないか確認して登録
            );
        }
    }
}