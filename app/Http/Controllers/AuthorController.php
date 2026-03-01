<?php

namespace App\Http\Controllers;


use App\Models\Author;
use App\Http\Requests\StoreAuthorRequest;
use App\Http\Resources\AuthorResource;

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $authors = Author::with('books')->paginate(10);
        return response()->json([
            'authors' => AuthorResource::collection($authors),
            'message' => 'Authors retrieved successfully'
            ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAuthorRequest $request)
    {
        $authors = Author:: create($request->validated());
            return new AuthorResource($authors);
            
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $author = Author::find($id);
        if (!$author) {
            return response()->json([
                'message' => 'Author not found'
            ], 404);
        }
        return new AuthorResource($authors);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreAuthorRequest $request, string $id)
    {
        $authors = Author::find($id);
        if (!$authors) {
            return response()->json([
                'message' => 'Author not found'
            ], 404);
        }
        $authors->update($request->validated());
        return new AuthorResource($authors);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Author $authors)
    {
        $authors->delete();
        return response()->json([
            'message' => 'Author deleted successfully'
        ], 200);
    }
}
