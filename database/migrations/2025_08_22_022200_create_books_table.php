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
            $table->id();
            $table->string('title');
            $table->string('title_transcription');
            $table->string('author');
            $table->string('publisher');
            $table->date('published_at');
            $table->integer('pages')->nullable();
            $table->string('acceptance_type');
            $table->date('acceptance_date');
            $table->string('acceptance_source');
            $table->integer('price')->nullable();
            $table->string('isbn', 13)->unique();
            $table->string('ndc', 10);
            $table->timestamps();

            // インデックスの追加
            $table->index('title');
            $table->index('author');
            $table->index('ndc');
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
