<?php

namespace App\Providers;

use App\Models\BorrowRecord;
use App\Observers\BorrowRecordObserver;
use Illuminate\Http\Resources\JsonApi\JsonApiResource;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Cap nested relationship includes at depth 3.
        // ?include=book.authors.books is depth 3 — allowed.
        // ?include=book.authors.books.reviews is depth 4 — rejected.
        JsonApiResource::maxRelationshipDepth(3);

        // Register the observer that fires the queue job on borrow creation
        BorrowRecord::observe(BorrowRecordObserver::class);
    }
}
