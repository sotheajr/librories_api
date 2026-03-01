<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Http\Resources\MemberResource;
use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query =Member::with('activeBorrowings');
        if($request->has('search')){
            $search = $request->search;
            $query->where(function($q) use ($search){
                $q->where('name','like',"%{$search}%")
                ->orWhere('email','like',"%{$search}%");
            });
        }
        if($request->has('status')){
            $query->where('status',$request->status);
        }
        $members = $query->paginate(10);
        return MemberResource::collection($members);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMemberRequest $request)
    {
        try {
             $member = Member::create($request->validated());
             return new MemberResource($member);
        } catch (\Exception $th) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to create member!' . $th->getMessage()
            ], 500);
        }
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
        try {
            $member->load('activeBorrowings','borrowings');
            return new MemberResource($member);
        } catch (\Exception $th) {
            return response()->json([
                'status' => false,
                'message' => 'the member is not found!' . $th->getMessage()
            ]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMemberRequest $request, Member $member)
    {
        try {
            $member->update($request->validated());
            $member->load('activeBorrowings','borrowings');
            return new MemberResource($member);
        } catch (\Exception $th) {
            return response()->json([
                'status' => false,
                'message' => 'the member is not found!' . $th->getMessage()
            ]);
        }
       
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id  )
    {
         $member = Member::find($id);
        if (!$member) {
        return response()->json([
            'status' => false,
            'message' => 'Member not found!'
        ], 404);
    } 
    try{
        if($member->activeBorrowings()->count()>0){
            return response()->json([
                'status'=>false,
                'message'=>'Cannot delete member with active borrowings!'
            ],422);
        }
        $member->delete();
        return response()->json([
            'status' => true,
            'message' => 'Member deleted successfully!'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Failed to delete member!' . $e->getMessage()
        ], 500);
    }
    }
}
