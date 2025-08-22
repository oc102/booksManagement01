<?php

namespace Tests\Feature\Api;

use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_books_list(): void
    {
        Book::factory()->count(5)->create();

        $response = $this->getJson('/api/books');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'author',
                        'publisher',
                        'isbn',
                    ],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_can_create_book(): void
    {
        $bookData = [
            'title' => 'テスト書籍',
            'title_transcription' => 'テストショセキ',
            'author' => 'テスト著者',
            'publisher' => 'テスト出版社',
            'published_at' => '2025-01-01',
            'pages' => 100,
            'acceptance_type' => '購入',
            'acceptance_date' => '2025-08-22',
            'acceptance_source' => 'テスト書店',
            'price' => 1000,
            'isbn' => '9784123456789',
            'ndc' => '000',
        ];

        $response = $this->postJson('/api/books', $bookData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'title',
                    'isbn',
                ],
            ]);

        $this->assertDatabaseHas('books', [
            'title' => 'テスト書籍',
            'isbn' => '9784123456789',
        ]);
    }

    public function test_cannot_create_book_with_duplicate_isbn(): void
    {
        Book::factory()->create(['isbn' => '9784123456789']);

        $bookData = [
            'title' => 'テスト書籍',
            'title_transcription' => 'テストショセキ',
            'author' => 'テスト著者',
            'publisher' => 'テスト出版社',
            'published_at' => '2025-01-01',
            'pages' => 100,
            'acceptance_type' => '購入',
            'acceptance_date' => '2025-08-22',
            'acceptance_source' => 'テスト書店',
            'price' => 1000,
            'isbn' => '9784123456789',
            'ndc' => '000',
        ];

        $response = $this->postJson('/api/books', $bookData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['isbn']);
    }

    public function test_can_update_book(): void
    {
        $book = Book::factory()->create();

        $updateData = [
            'title' => '更新テスト書籍',
            'title_transcription' => 'コウシンテストショセキ',
            'author' => '更新テスト著者',
            'publisher' => '更新テスト出版社',
            'published_at' => '2025-01-01',
            'pages' => 200,
            'acceptance_type' => '購入',
            'acceptance_date' => '2025-08-22',
            'acceptance_source' => '更新テスト書店',
            'price' => 2000,
            'isbn' => '9784987654321',
            'ndc' => '100',
        ];

        $response = $this->putJson("/api/books/{$book->id}", $updateData);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'title',
                    'isbn',
                ],
            ]);

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => '更新テスト書籍',
            'isbn' => '9784987654321',
        ]);
    }

    public function test_can_delete_book(): void
    {
        $book = Book::factory()->create();

        $response = $this->deleteJson("/api/books/{$book->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_can_search_books(): void
    {
        Book::factory()->create(['title' => '検索テスト本']);
        Book::factory()->create(['title' => '別の本']);

        $response = $this->getJson('/api/books?search=検索テスト');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', '検索テスト本');
    }
}
