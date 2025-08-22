<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class BookController extends Controller
{
    /**
     * 書籍一覧を取得
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $cacheKey = 'books.' . md5(json_encode($request->all()));
        
        $books = cache()->remember($cacheKey, now()->addMinutes(30), function () use ($request) {
            return Book::query()
                ->select(['id', 'title', 'author', 'publisher', 'isbn', 'ndc', 'created_at'])
                ->search($request->input('search'))
                ->ndc($request->input('ndc'))
                ->orderBy($request->input('sort', 'created_at'), $request->input('order', 'desc'))
                ->paginate($request->input('per_page', 20));
        });

        return BookResource::collection($books);
    }

    /**
     * 書籍を登録
     */
    public function store(BookRequest $request): BookResource
    {
        $book = Book::create($request->validated());
        return new BookResource($book);
    }

    /**
     * 書籍詳細を取得
     */
    public function show(Book $book): BookResource
    {
        return new BookResource($book);
    }

    /**
     * 書籍を更新
     */
    public function update(BookRequest $request, Book $book): BookResource
    {
        $book->update($request->validated());
        return new BookResource($book);
    }

    /**
     * 書籍を削除
     */
    public function destroy(Book $book): Response
    {
        $book->delete();
        return response()->noContent();
    }
}
