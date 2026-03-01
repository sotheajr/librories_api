<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Http\Resources\BookResource;

class BookControllerV2 extends Controller
{
    public function  firstFiveBooks(){
    $books=Book::latest()->take(5)->get();
    return BookResource::collection($books);
}
}
