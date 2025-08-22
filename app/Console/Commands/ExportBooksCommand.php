<?php

namespace App\Console\Commands;

use App\Models\Book;
use Illuminate\Console\Command;
use League\Csv\Reader;
use League\Csv\Writer;
use Carbon\Carbon;

class ExportBooksCommand extends Command
{
    protected $signature = 'books:export {file? : The path to export the CSV file}';
    protected $description = '書籍データをCSVファイルにエクスポートします';

    public function handle()
    {
        $file = $this->argument('file') ?? storage_path('app/exports/books_' . date('Y-m-d_His') . '.csv');
        
        // CSVファイルの作成
        $csv = Writer::createFromPath($file, 'w');
        $csv->setDelimiter(',');
        $csv->insertOne([
            'ID',
            'タイトル',
            '著者',
            '出版社',
            'ISBN',
            'NDC',
            '受入種別',
            '受入日',
            '価格',
            '出版年',
            '作成日',
            '更新日'
        ]);

        // データの書き込み
        Book::chunk(1000, function($books) use ($csv) {
            foreach ($books as $book) {
                $csv->insertOne([
                    $book->id,
                    $book->title,
                    $book->author,
                    $book->publisher,
                    $book->isbn,
                    $book->ndc,
                    $book->acceptance_type,
                    $book->acceptance_date->format('Y-m-d'),
                    $book->price,
                    $book->published_year,
                    $book->created_at->format('Y-m-d H:i:s'),
                    $book->updated_at->format('Y-m-d H:i:s')
                ]);
            }
        });

        $this->info("CSVファイルが正常にエクスポートされました: {$file}");
    }
}
