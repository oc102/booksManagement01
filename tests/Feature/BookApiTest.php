<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BookApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_books()
    {
        $books = Book::factory()->count(5)->create();

        $response = $this->getJson('/api/books');

        $response->assertStatus(200)
            ->assertJsonCount(5, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'author',
                        'publisher',
                        'isbn',
                        'ndc',
                        'acceptance_type',
                        'acceptance_date',
                    ]
                ]
            ]);
    }

    public function test_can_search_books_by_keyword()
    {
        Book::factory()->create(['title' => 'PHP Programming']);
        Book::factory()->create(['title' => 'Laravel Guide']);
        Book::factory()->create(['title' => 'Vue.js Tutorial']);

        $response = $this->getJson('/api/books?keyword=PHP');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'PHP Programming');
    }

    public function test_can_filter_books_by_acceptance_type()
    {
        Book::factory()->count(3)->create(['acceptance_type' => 'purchase']);
        Book::factory()->count(2)->create(['acceptance_type' => 'donation']);

        $response = $this->getJson('/api/books?acceptance_type=purchase');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_can_create_book()
    {
        $bookData = [
            'title' => 'Test Book',
            'author' => 'Test Author',
            'publisher' => 'Test Publisher',
            'isbn' => '9784123456789',
            'ndc' => '007',
            'price' => 2000,
            'published_year' => 2025,
            'acceptance_date' => '2025-08-22',
            'acceptance_type' => 'purchase',
        ];

        $response = $this->postJson('/api/books', $bookData);

        $response->assertStatus(201)
            ->assertJsonPath('data.title', 'Test Book');
    }

    public function test_cannot_create_book_with_invalid_data()
    {
        $response = $this->postJson('/api/books', [
            'title' => '',
            'author' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'author']);
    }
}
