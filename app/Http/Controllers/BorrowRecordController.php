<?php

namespace App\Http\Controllers;

use App\Enums\BorrowStatus;
use App\Http\Resources\BorrowRecordResource;
use App\Models\Book;
use App\Models\BorrowRecord;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class BorrowRecordController extends Controller
{
    public function index(): ResourceCollection
    {
        return BorrowRecordResource::collection(BorrowRecord::all());
    }

    public function show(BorrowRecord $record): BorrowRecordResource
    {
        // The observer loaded user & book, but here we do it explicitly
        // to demo includePreviouslyLoadedRelationships on a sub-resource.
        return new BorrowRecordResource($record);
    }

    public function store(Request $request): BorrowRecordResource
    {
        $data = $request->validate([
            'user_id' => 'required|uuid|exists:users,id',
            'book_id' => 'required|uuid|exists:books,id',
            'due_date' => 'required|date|after:today',
        ]);

        $data['status'] = BorrowStatus::Pending->value;
        $data['borrowed_at'] = now();

        // Mark the book as unavailable
        Book::find($data['book_id'])->update(['is_available' => false]);

        // Creating the record fires BorrowRecordObserver::created()
        // which dispatches SendBorrowConfirmationJob to Redis.
        $record = BorrowRecord::create($data);

        return new BorrowRecordResource($record);
    }

    public function update(Request $request, BorrowRecord $record): BorrowRecordResource
    {
        $data = $request->validate([
            'status' => ['sometimes', Rule::enum(BorrowStatus::class)],
        ]);

        if (isset($data['status']) && $data['status'] === BorrowStatus::Returned->value) {
            $data['returned_at'] = now();
        }

        $record->update($data);

        // Observer::updated() fires here — marks book as available if returned.

        return new BorrowRecordResource($record->fresh());
    }

    public function destroy(BorrowRecord $record): Response
    {
        $record->delete();

        return response()->noContent();
    }
}
