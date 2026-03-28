<?php

namespace App\Http\Controllers;

use App\Enums\BorrowStatus;
use App\Http\Resources\BorrowRecordResource;
use App\Models\Book;
use App\Models\BorrowRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class BorrowRecordController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return BorrowRecordResource::collection(BorrowRecord::all());
    }

    // The parameter name MUST match the route model binding key.
    // Route::apiResource('borrow-records', ...) generates {borrow_record},
    // so the parameter must be $borrowRecord — not $record.
    public function show(BorrowRecord $borrowRecord): BorrowRecordResource
    {
        return new BorrowRecordResource($borrowRecord);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'user_id' => 'required|uuid|exists:users,id',
            'book_id' => 'required|uuid|exists:books,id',
            'due_date' => 'required|date|after:today',
        ]);

        $data['status'] = BorrowStatus::Pending->value;
        $data['borrowed_at'] = now();

        Book::findOrFail($data['book_id'])->update(['is_available' => false]);

        // BorrowRecordObserver::created() fires here →
        // dispatches SendBorrowConfirmationJob onto the Redis 'notifications' queue
        $borrowRecord = BorrowRecord::create($data);

        return (new BorrowRecordResource($borrowRecord))->response()->setStatusCode(201);
    }

    public function update(Request $request, BorrowRecord $borrowRecord): BorrowRecordResource
    {
        $data = $request->validate([
            'status' => ['sometimes', Rule::enum(BorrowStatus::class)],
        ]);

        if (isset($data['status']) && $data['status'] === BorrowStatus::Returned->value) {
            $data['returned_at'] = now();
        }

        $borrowRecord->update($data);

        // BorrowRecordObserver::updated() fires here.
        // When status === 'returned', the observer marks the book available again.

        return new BorrowRecordResource($borrowRecord->fresh());
    }

    public function destroy(BorrowRecord $borrowRecord): Response
    {
        $borrowRecord->delete();

        return response()->noContent(); // 204
    }
}
