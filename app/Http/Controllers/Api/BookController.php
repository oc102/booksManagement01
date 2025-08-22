<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Response as ResponseFacade;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class BookController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $cacheKey = 'books.' . md5(json_encode($request->all()));
        $perPage = $request->input('per_page', 10);
        
        $books = app('cache')->remember($cacheKey, now()->addMinutes(30), function () use ($request, $perPage) {
            return Book::query()
                ->select([
                    'id', 'title', 'author', 'publisher', 'isbn', 
                    'ndc', 'acceptance_type', 'acceptance_date', 
                    'price', 'published_year', 'created_at'
                ])
                ->when($request->input('keyword'), fn($query) => $query->search($request->input('keyword')))
                ->when($request->input('ndc'), fn($query) => $query->ndc($request->input('ndc')))
                ->when($request->input('acceptance_type'), fn($query) => $query->acceptanceType($request->input('acceptance_type')))
                ->when($request->input('isbn'), fn($query) => $query->where('isbn', $request->input('isbn')))
                ->when(
                    $request->has('sort'),
                    fn($query) => $this->applySorting($query, $request->input('sort')),
                    fn($query) => $query->latest('acceptance_date')
                )
                ->paginate($perPage);
        });

        return BookResource::collection($books);
    }

    public function store(BookRequest $request): BookResource
    {
        $book = Book::create($request->validated());
        app('cache')->tags('books')->flush();
        return new BookResource($book);
    }

    public function show(Book $book): BookResource
    {
        $cacheKey = 'book.' . $book->id;
        
        return app('cache')->remember($cacheKey, now()->addHour(), function () use ($book) {
            return new BookResource($book);
        });
    }

    public function update(BookRequest $request, Book $book): BookResource
    {
        $book->update($request->validated());
        app('cache')->forget('book.' . $book->id);
        app('cache')->tags('books')->flush();
        return new BookResource($book);
    }

    public function destroy(Book $book): Response
    {
        $book->delete();
        app('cache')->forget('book.' . $book->id);
        app('cache')->tags('books')->flush();
        return ResponseFacade::noContent();
    }

    private function applySorting($query, string $sort)
    {
        $sorts = explode(',', $sort);
        foreach ($sorts as $sortOption) {
            $parts = explode('_', $sortOption);
            if (count($parts) >= 2) {
                $field = $parts[0];
                $direction = end($parts) === 'desc' ? 'desc' : 'asc';
                
                if (in_array($field, [
                    'title', 'author', 'publisher', 'published_year',
                    'acceptance_date', 'acceptance_type', 'ndc', 'price'
                ])) {
                    $query->orderBy($field, $direction);
                }
            }
        }
        return $query;
    }
}
