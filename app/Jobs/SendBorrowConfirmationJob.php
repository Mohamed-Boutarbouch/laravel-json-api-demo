<?php

namespace App\Jobs;

use App\Models\BorrowRecord;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendBorrowConfirmationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // Retry up to 3 times before marking as failed
    public int $tries = 3;

    // Wait 60 seconds between retries
    public int $backoff = 60;

    public function __construct(
        public readonly BorrowRecord $borrowRecord,
    ) {
        // Route this job to the "notifications" queue on Redis
        $this->onQueue('notifications');
    }

    public function handle(): void
    {
        // In a real app: Mail::to($this->borrowRecord->user)->send(new BorrowConfirmation(...))
        // Here we log so you can verify the job ran in Postman flow.
        Log::info('Borrow confirmation dispatched', [
            'borrow_record_id' => $this->borrowRecord->id,
            'user' => $this->borrowRecord->user->name,
            'book' => $this->borrowRecord->book->title,
            'due_date' => $this->borrowRecord->due_date->toDateString(),
            'status' => $this->borrowRecord->status->value,
        ]);
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('BorrowConfirmationJob failed', [
            'borrow_record_id' => $this->borrowRecord->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
