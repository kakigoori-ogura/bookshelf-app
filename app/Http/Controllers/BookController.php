<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    /**
     * 書籍一覧画面を表示
     */
    public function index(): View
    {
        $books = Book::with('genres')
            ->latest()
            ->paginate(10);

        return view('books.index', compact('books'));
    }

    /**
     * 書籍詳細画面を表示
     */
    public function show(Book $book): View
    {
        // 関連データ（ジャンル、レビュー投稿者）を取得
        $book->load(['genres', 'reviews.user']);

        // 書籍詳細画面を表示
        return view('books.show', compact('book'));
    }

    public function create(): View
    {
    $genres = Genre::all();

    return view('books.create', compact('genres'));
    }
}