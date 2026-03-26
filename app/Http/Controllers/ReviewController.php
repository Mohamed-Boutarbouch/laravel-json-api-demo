<?php

namespace App\Http\Controllers;

use App\Http\Resources\ReviewResource;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Http\Response;

class ReviewController extends Controller
{
    public function index(): ResourceCollection
    {
        return ReviewResource::collection(Review::all());
    }

    public function show(Review $review): ReviewResource
    {
        return new ReviewResource($review);
    }

    public function store(Request $request): ReviewResource
    {
        $review = Review::create($request->validate([
            'user_id' => 'required|uuid|exists:users,id',
            'book_id' => 'required|uuid|exists:books,id',
            'rating' => 'required|integer|min:1|max:5',
            'body' => 'nullable|string',
        ]));

        return new ReviewResource($review);
    }

    public function destroy(Review $review): Response
    {
        $review->delete();

        return response()->noContent();
    }
}
