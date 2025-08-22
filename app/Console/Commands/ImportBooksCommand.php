<?php

namespace App\Console\Commands;

use App\Models\Book;
use Illuminate\Console\Command;
use League\Csv\Reader;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ImportBooksCommand extends Command
{
    protected $signature = 'books:import {file : The path to the CSV file}';
    protected $description = 'CSVファイルから書籍データをインポートします';

    public function handle()
    {
        $file = $this->argument('file');
        
        if (!file_exists($file)) {
            $this->error("ファイルが見つかりません: {$file}");
            return 1;
        }

        $csv = Reader::createFromPath($file, 'r');
        $csv->setHeaderOffset(0);
        $records = $csv->getRecords();
        
        DB::beginTransaction();
        
        try {
            $successCount = 0;
            $errorCount = 0;
            
            foreach ($records as $offset => $record) {
                $validator = Validator::make($record, [
                    'タイトル' => 'required|string|max:255',
                    '著者' => 'required|string|max:255',
                    '出版社' => 'required|string|max:255',
                    'ISBN' => 'required|string|max:13',
                    'NDC' => 'required|string|max:10',
                    '価格' => 'required|integer',
                    '出版年' => 'required|integer',
                    '受入日' => 'required|date',
                    '受入種別' => 'required|in:purchase,donation',
                ]);

                if ($validator->fails()) {
                    $this->warn("行 {$offset}: バリデーションエラー - " . implode(', ', $validator->errors()->all()));
                    $errorCount++;
                    continue;
                }

                Book::create([
                    'title' => $record['タイトル'],
                    'author' => $record['著者'],
                    'publisher' => $record['出版社'],
                    'isbn' => $record['ISBN'],
                    'ndc' => $record['NDC'],
                    'price' => $record['価格'],
                    'published_year' => $record['出版年'],
                    'acceptance_date' => $record['受入日'],
                    'acceptance_type' => $record['受入種別'],
                ]);

                $successCount++;
            }
            
            DB::commit();
            
            $this->info("インポート完了");
            $this->info("成功: {$successCount}件");
            if ($errorCount > 0) {
                $this->warn("エラー: {$errorCount}件");
            }
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("エラーが発生しました: " . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
