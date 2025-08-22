<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'title_transcription' => $this->title_transcription,
            'author' => $this->author,
            'publisher' => $this->publisher,
            'published_at' => $this->published_at->format('Y-m-d'),
            'pages' => $this->pages,
            'acceptance_type' => $this->acceptance_type,
            'acceptance_date' => $this->acceptance_date->format('Y-m-d'),
            'acceptance_source' => $this->acceptance_source,
            'price' => $this->price,
            'isbn' => $this->isbn,
            'ndc' => $this->ndc,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
