<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Genre;
use App\Models\User;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // 登録者（山田太郎さんなど、最初のユーザー）を取得
        $user = User::first();

        // 登録する11冊のデータリスト
        $booksData = [
            [
                'number' => 1,
                'title' => '吾輩は猫である',
                'author' => '夏目漱石',
                'isbn' => '9784101010014',
                'published_at' => '1905-01-01',
                'genres' => ['小説'],
                'description' => '夏目漱石の代表作。猫の視点から人間模様を描いた名作小説です。',
            ],
            [
                'number' => 2,
                'title' => '人を動かす',
                'author' => 'D・カーネギー',
                'isbn' => '9784422100524',
                'published_at' => '1936-10-01',
                'genres' => ['ビジネス', '自己啓発'],
                'description' => '人間関係の原則を説いた、時代を超えたベストセラー。',
            ],
            [
                'number' => 3,
                'title' => 'リーダブルコード',
                'author' => 'Dustin Boswell',
                'isbn' => '9784873115658',
                'published_at' => '2012-06-23',
                'genres' => ['技術書'],
                'description' => 'より良いコードを書くためのシンプルで実践的なテクニック。',
            ],
            [
                'number' => 4,
                'title' => '7つの習慣',
                'author' => 'スティーブン・R・コヴィー',
                'isbn' => '9784863940246',
                'published_at' => '2013-08-30',
                'genres' => ['ビジネス', '自己啓発'],
                'description' => '成功のための普遍的な原則をまとめた成功哲学のバイブル。',
            ],
            [
                'number' => 5,
                'title' => '坊っちゃん',
                'author' => '夏目漱石',
                'isbn' => '9784101010021',
                'published_at' => '1906-04-01',
                'genres' => ['小説'],
                'description' => '正義感あふれる若き教師の活躍を描いた爽快な小説。',
            ],
            [
                'number' => 6,
                'title' => 'サピエンス全史',
                'author' => 'ユヴァル・ノア・ハラリ',
                'isbn' => '9784309226712',
                'published_at' => '2016-09-08',
                'genres' => ['歴史', '科学'],
                'description' => '人類の歴史と未来を壮大なスケールで解き明かす一冊。',
            ],
            [
                'number' => 7,
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'isbn' => '9784048930598',
                'published_at' => '2017-12-18',
                'genres' => ['技術書'],
                'description' => 'アジャイルソフトウェア達人の技を学ぶコード設計書。',
            ],
            [
                'number' => 8,
                'title' => '嫌われる勇気',
                'author' => '岸見一郎・古賀史健',
                'isbn' => '9784478025819',
                'published_at' => '2013-12-13',
                'genres' => ['自己啓発'],
                'description' => 'アドラー心理学を対話形式で分かりやすく解説したベストセラー。',
            ],
            [
                'number' => 9,
                'title' => '火花',
                'author' => '又吉直樹',
                'isbn' => '9784163902302',
                'published_at' => '2015-03-11',
                'genres' => ['小説'],
                'description' => 'お笑い芸人・又吉直樹が描く、売れない芸人たちの葛藤と純愛。',
            ],
            [
                'number' => 10,
                'title' => 'FACTFULNESS',
                'author' => 'ハンス・ロスリング',
                'isbn' => '9784822289607',
                'published_at' => '2019-01-11',
                'genres' => ['ビジネス', '科学'],
                'description' => 'データに基づき、世界を正しく見る重要性を伝える話題作。',
            ],
            [
                'number' => 11,
                'title' => 'コンテナ物語',
                'author' => 'マルク・レビンソン',
                'isbn' => '9784822251468',
                'published_at' => '2007-01-18',
                'genres' => ['ビジネス', '歴史'],
                'description' => '四角い箱（コンテナ）がいかに世界経済を変えたかを描く歴史書。',
            ],
        ];

        foreach ($booksData as $data) {
            // 1. 書籍を登録（ISBNで重複を防ぐ）
            $book = Book::firstOrCreate(
                ['isbn' => $data['isbn']],
                [
                    'user_id' => $user?->id, // ユーザーが存在すればそのIDを設定
                    'title' => $data['title'],
                    'author' => $data['author'],
                    'published_at' => $data['published_at'],
                    'description' => $data['description'],
                    'image_url' => "https://placehold.co/200x300/e2e8f0/475569?text={$data['number']}",
                ]
            );

            // 2. ジャンルを紐づける
            $genreIds = Genre::whereIn('name', $data['genres'])->pluck('id');
            $book->genres()->sync($genreIds);
        }
    }
}