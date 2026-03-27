<?php

namespace Database\Seeders;

use App\Enums\BorrowStatus;
use App\Models\Author;
use App\Models\Book;
use App\Models\BorrowRecord;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Users ────────────────────────────────────────────────
        $mohammed = User::create([
            'name' => 'Mohammed',
            'email' => 'mohammed@example.com',
            'password' => Hash::make('password'),
        ]);

        $sara = User::create([
            'name' => 'Sara',
            'email' => 'sara@example.com',
            'password' => Hash::make('password'),
        ]);

        $karim = User::create([
            'name' => 'Karim',
            'email' => 'karim@example.com',
            'password' => Hash::make('password'),
        ]);

        // ── Authors ──────────────────────────────────────────────
        $frank = Author::create([
            'name' => 'Frank Herbert',
            'bio' => 'American science fiction author best known for the Dune series.',
        ]);

        $ursula = Author::create([
            'name' => 'Ursula K. Le Guin',
            'bio' => 'Author of speculative fiction including The Left Hand of Darkness.',
        ]);

        $orwell = Author::create([
            'name' => 'George Orwell',
            'bio' => 'English novelist and essayist, known for Nineteen Eighty-Four and Animal Farm.',
        ]);

        $tolkien = Author::create([
            'name' => 'J.R.R. Tolkien',
            'bio' => 'English author and philologist, creator of Middle-earth.',
        ]);

        $dostoevsky = Author::create([
            'name' => 'Fyodor Dostoevsky',
            'bio' => 'Russian novelist known for Crime and Punishment and The Brothers Karamazov.',
        ]);

        // ── Categories ───────────────────────────────────────────
        $scifi = Category::create([
            'name' => 'Science Fiction',
            'slug' => 'science-fiction',
            'description' => 'Speculative fiction dealing with futuristic science and technology.',
        ]);

        $dystopia = Category::create([
            'name' => 'Dystopia',
            'slug' => 'dystopia',
            'description' => 'Fiction set in oppressive, imagined societies of the future.',
        ]);

        $fantasy = Category::create([
            'name' => 'Fantasy',
            'slug' => 'fantasy',
            'description' => 'Fiction involving magic, mythical creatures, and imagined worlds.',
        ]);

        $classic = Category::create([
            'name' => 'Classic Literature',
            'slug' => 'classic-literature',
            'description' => 'Enduring works of literary fiction across centuries.',
        ]);

        // ── Books ────────────────────────────────────────────────

        // Science Fiction
        $dune = Book::create([
            'category_id' => $scifi->id,
            'title' => 'Dune',
            'slug' => 'dune',
            'is_available' => true,
            'published_at' => '1965-08-01',
            'metadata' => ['pages' => 412, 'language' => 'en', 'isbn' => '978-0441013593'],
        ]);

        $leftHand = Book::create([
            'category_id' => $scifi->id,
            'title' => 'The Left Hand of Darkness',
            'slug' => 'the-left-hand-of-darkness',
            'is_available' => true,
            'published_at' => '1969-03-01',
            'metadata' => ['pages' => 304, 'language' => 'en', 'isbn' => '978-0441478125'],
        ]);

        // Dystopia
        $nineteenEightyFour = Book::create([
            'category_id' => $dystopia->id,
            'title' => 'Nineteen Eighty-Four',
            'slug' => 'nineteen-eighty-four',
            'is_available' => false, // currently borrowed — see borrow records below
            'published_at' => '1949-06-08',
            'metadata' => ['pages' => 328, 'language' => 'en', 'isbn' => '978-0451524935'],
        ]);

        $animalFarm = Book::create([
            'category_id' => $dystopia->id,
            'title' => 'Animal Farm',
            'slug' => 'animal-farm',
            'is_available' => true,
            'published_at' => '1945-08-17',
            'metadata' => ['pages' => 112, 'language' => 'en', 'isbn' => '978-0451526342'],
        ]);

        // Fantasy
        $lotr = Book::create([
            'category_id' => $fantasy->id,
            'title' => 'The Lord of the Rings',
            'slug' => 'the-lord-of-the-rings',
            'is_available' => true,
            'published_at' => '1954-07-29',
            'metadata' => ['pages' => 1178, 'language' => 'en', 'isbn' => '978-0618640157'],
        ]);

        // Classic Literature
        $crimeAndPunishment = Book::create([
            'category_id' => $classic->id,
            'title' => 'Crime and Punishment',
            'slug' => 'crime-and-punishment',
            'is_available' => false, // currently borrowed — see borrow records below
            'published_at' => '1866-01-01',
            'metadata' => ['pages' => 551, 'language' => 'en', 'isbn' => '978-0143058144'],
        ]);

        // ── Many-to-many: attach authors to books ────────────────
        $dune->authors()->attach($frank->id);
        $leftHand->authors()->attach($ursula->id);
        $nineteenEightyFour->authors()->attach($orwell->id);
        $animalFarm->authors()->attach($orwell->id);  // Orwell wrote both
        $lotr->authors()->attach($tolkien->id);
        $crimeAndPunishment->authors()->attach($dostoevsky->id);

        // ── Reviews ──────────────────────────────────────────────
        Review::create([
            'user_id' => $mohammed->id,
            'book_id' => $dune->id,
            'rating' => 5,
            'body' => 'An absolute masterpiece of world-building. The ecology, politics, and religion all interlock perfectly.',
        ]);

        Review::create([
            'user_id' => $sara->id,
            'book_id' => $dune->id,
            'rating' => 4,
            'body' => 'Dense but rewarding. Takes patience to get into but hard to put down once it clicks.',
        ]);

        Review::create([
            'user_id' => $karim->id,
            'book_id' => $nineteenEightyFour->id,
            'rating' => 5,
            'body' => 'Still terrifyingly relevant. Orwell was onto something that keeps proving itself true.',
        ]);

        Review::create([
            'user_id' => $mohammed->id,
            'book_id' => $lotr->id,
            'rating' => 5,
            'body' => 'Nothing else comes close. The appendices alone are worth reading.',
        ]);

        Review::create([
            'user_id' => $sara->id,
            'book_id' => $crimeAndPunishment->id,
            'rating' => 4,
            'body' => 'Psychologically intense. Raskolnikov is one of the most compelling characters in all of literature.',
        ]);

        Review::create([
            'user_id' => $karim->id,
            'book_id' => $leftHand->id,
            'rating' => 5,
            'body' => 'Le Guin writes about gender and society in a way that feels completely fresh even decades later.',
        ]);

        // ── Borrow Records ───────────────────────────────────────

        // Active borrow (Mohammed has 1984 — currently borrowed, due in the future)
        BorrowRecord::create([
            'user_id' => $mohammed->id,
            'book_id' => $nineteenEightyFour->id,
            'status' => BorrowStatus::Active->value,
            'due_date' => now()->addDays(14)->toDateString(),
            'borrowed_at' => now()->subDays(3),
        ]);

        // Overdue borrow (Sara has Crime and Punishment — past due, not returned)
        // This will make BorrowRecord::isOverdue() return true — test it in Postman.
        BorrowRecord::create([
            'user_id' => $sara->id,
            'book_id' => $crimeAndPunishment->id,
            'status' => BorrowStatus::Active->value,
            'due_date' => now()->subDays(10)->toDateString(), // past due
            'borrowed_at' => now()->subDays(24),
        ]);

        // Returned borrow (Karim returned Dune — completed lifecycle)
        BorrowRecord::create([
            'user_id' => $karim->id,
            'book_id' => $dune->id,
            'status' => BorrowStatus::Returned->value,
            'due_date' => now()->subDays(5)->toDateString(),
            'borrowed_at' => now()->subDays(19),
            'returned_at' => now()->subDays(6),
        ]);

        // Pending borrow (Karim queued up for Animal Farm)
        BorrowRecord::create([
            'user_id' => $karim->id,
            'book_id' => $animalFarm->id,
            'status' => BorrowStatus::Pending->value,
            'due_date' => now()->addDays(21)->toDateString(),
            'borrowed_at' => null,
        ]);

        $this->command->info('Seeded: 3 users, 5 authors, 4 categories, 6 books, 6 reviews, 4 borrow records.');
        $this->command->info('IDs are UUIDs — run `php artisan db:show --table=books` or hit GET /api/books to grab them.');
    }
}
