<?php

namespace App\Http\Controllers;

use App\Http\Resources\ReviewResource;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ReviewController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ReviewResource::collection(Review::all());
    }

    public function show(Review $review): ReviewResource
    {
        return new ReviewResource($review);
    }

    public function store(Request $request): JsonResponse
    {
        $review = Review::create($request->validate([
            'user_id' => 'required|uuid|exists:users,id',
            'book_id' => 'required|uuid|exists:books,id',
            'rating' => 'required|integer|min:1|max:5',
            'body' => 'nullable|string',
        ]));

        return (new ReviewResource($review))->response()->setStatusCode(201);
    }

    public function update(Request $request, Review $review): ReviewResource
    {
        $review->update($request->validate([
            'rating' => 'sometimes|integer|min:1|max:5',
            'body' => 'nullable|string',
        ]));

        return new ReviewResource($review->fresh());
    }

    public function destroy(Review $review): Response
    {
        $review->delete();

        return response()->noContent(); // 204
    }
}
