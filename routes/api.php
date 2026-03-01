<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\V2\BookControllerV2;
use App\Models\Borrowing;
use App\Models\Book;
use App\Models\Member;
use \App\Models\Author;



Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('V1')->group(function () {
        Route::get('/user', [AuthController::class, 'user']);
        Route::get('/logout', [AuthController::class, 'logout']);
        Route::apiResource('authors', AuthorController::class);
        Route::apiResource('books', BookController::class);
        Route::apiResource('members', MemberController::class);
        Route::apiResource('borrowings', BorrowingController::class)->only(['index', 'store', 'show']);
        Route::get('borrowings/overdue/list', [BorrowingController::class, 'overdue']);
        Route::post('borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook']);
        Route::get('statistics', function () {
           $totalAuthor=Author::count();
           $totalBooks = Book::count();
           $totalMembers = Member::count();
           $overdueBorrowings = Borrowing::where('status', 'borrowed')->count();
           $bookBorrowed= Borrowing::where('status', 'overdue')->count();
           $returnbook = Borrowing::where('status', 'returned')->count();
           return response()->json([
               'total_authors' => $totalAuthor,
               'total_books' => $totalBooks,
               'total_members' => $totalMembers,
               'active_borrowed' => $bookBorrowed,
               'overdue_borrowings' => $overdueBorrowings,
               'returned_books' => $returnbook,
           ]);
       });
    });
    Route::prefix('V2')->group(function () {
        Route::get('/latest/Five/Books', [BookControllerV2::class, 'firstFiveBooks']);
        Route::get('/user', [AuthController::class, 'user']);
        Route::get('/logout', [AuthController::class, 'logout']);
        Route::apiResource('authors', AuthorController::class);
        Route::apiResource('books', BookController::class);
        Route::apiResource('members', MemberController::class);
        Route::apiResource('borrowings', BorrowingController::class)->only(['index', 'store', 'show']);
        Route::get('borrowings/overdue/list', [BorrowingController::class, 'overdue']);
        Route::post('borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook']);
        Route::get('statistics', function () {
           $totalAuthor=Author::count();
           $totalBooks = Book::count();
           $totalMembers = Member::count();
           $overdueBorrowings = Borrowing::where('status', 'borrowed')->count();
           $bookBorrowed= Borrowing::where('status', 'overdue')->count();
           $returnbook = Borrowing::where('status', 'returned')->count();
           return response()->json([
               'total_authors' => $totalAuthor,
               'total_books' => $totalBooks,
               'total_members' => $totalMembers,
               'active_borrowed' => $bookBorrowed,
               'overdue_borrowings' => $overdueBorrowings,
               'returned_books' => $returnbook,
           ]);
    
        });       
           
    });
});