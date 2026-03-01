<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Http\Resources\BorrowingResource;
use App\Http\Requests\BorrowingRequest;
use App\Models\Book;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query= Borrowing::with(['book','member']);
        if($request->has('status')){
            $query->where('status',$request->status);
        }
        if($request->has('member_id')){
            $query->where('member_id',$request->member_id);
        }
        $borrowings = $query->latest()->paginate(15);

        return BorrowingResource::collection($borrowings);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BorrowingRequest $request)
    {
       $book=Book::find($request->book_id);
         if(!$book->isAvailable()){
           return response()->json(['message'=>'No available copies for this book'],400);
         }
           $borrowing=Borrowing::create($request->validated());
            
            $borrowing->load(['book','member']);
            $book->borrow();
            return new BorrowingResource($borrowing);
    }

    /**
     * Display the specified resource.
     */
    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['book','member'])    ;
        return new BorrowingResource($borrowing);
    }
     public function returnBook(Borrowing $borrowing){
        if($borrowing->status !=='borrowed'){
            
         return response()->json(['message'=>'This book has already been returned'],400);
        }
        $borrowing->update([
             'returned_date'=>now(),
            'status'=>'returned'
            
            ]);
        
        $borrowing->book->returnBook();
        $borrowing->load(['book','member']);
        return new BorrowingResource($borrowing);
     }
     public function overdue(){
        $overdueBorrowings=Borrowing::with(['book','member'])
        ->where('status','borrowed')
        ->where('due_date','<',now())
        ->get();
        Borrowing::whereIn('status',['borrowed'])
        ->where('due_date','<',now())
        ->update(['status'=>'overdue']);

        return BorrowingResource::collection($overdueBorrowings);

        
     }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
