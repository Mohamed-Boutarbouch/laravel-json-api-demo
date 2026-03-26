<?php

namespace App\Observers;

use App\Jobs\SendBorrowConfirmationJob;
use App\Models\BorrowRecord;

class BorrowRecordObserver
{
    /**
     * When a borrow record is created, dispatch the confirmation job.
     * The job runs asynchronously on Redis — the HTTP response returns
     * immediately without waiting for the email/log to complete.
     */
    public function created(BorrowRecord $borrowRecord): void
    {
        // Eager-load the relations the job needs so it doesn't N+1 inside the job
        $borrowRecord->load('user', 'book');

        SendBorrowConfirmationJob::dispatch($borrowRecord);
    }

    /**
     * When a book is returned, mark the book as available again.
     * This is a simple side-effect that doesn't need a queue.
     */
    public function updated(BorrowRecord $borrowRecord): void
    {
        if ($borrowRecord->wasChanged('status') &&
            $borrowRecord->status->value === 'returned') {
            $borrowRecord->book->update(['is_available' => true]);
        }
    }
}
