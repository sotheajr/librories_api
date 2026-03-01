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
        'title' =>$this->title,
        'published_date'=>$this->published_date,
        'genre'=>$this->genre,
        'isbn'=>$this->isbn,
        'description'=>$this->description,
        'total_copies'=>$this->total_copies,
        'available_copies'=>$this->available_copies,
        'price'=>$this->price, 
        'cover_image'=>$this->cover_image,
        'status'=>$this->status,
        'is_Available'=>$this->isAvailable(),
        'author'=> new AuthorResource($this->whenLoaded('author'))
    
        ];
    }
}
