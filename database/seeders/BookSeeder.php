<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::create([
            'title' => '1984',
            'description' => 'Dystopian novel where Winston feels frustrated by the oppression of the Party.',
            'price' => 75000,
            'stock' => 50,
            'cover_photo' => '1984.jpg',
            'genre_id' => 1,
            'author_id' => 1
        ]);

        Book::create([
            'title' => 'The Midnight Library',
            'description' => 'Nora Seed finds herself in a library between life and death.',
            'price' => 100000,
            'stock' => 30,
            'cover_photo' => 'midnight_library.jpg',
            'genre_id' => 2,
            'author_id' => 2
        ]);

        Book::create([
            'title' => 'Wonder',
            'description' => 'A story of a boy who was born with genetic syndrome.',
            'price' => 115000,
            'stock' => 63,
            'cover_photo' => 'wonder.jpg',
            'genre_id' => 2,
            'author_id' => 3
        ]);

        Book::create([
            'title' => 'Atomic Habits',
            'description' => 'A comprehensive, practical guide on how to change your habits and get !% better every day.',
            'price' => 250000,
            'stock' => 14,
            'cover_photo' => 'atomic_habits.jpg',
            'genre_id' => 3,
            'author_id' => 4
        ]);

        Book::create([
            'title' => 'The Fault in Our Stars',
            'description' => 'Seventeen-year-old Hazel Grace attends cancer support group and met Augustus.',
            'price' => 85000,
            'stock' => 87,
            'cover_photo' => 'tfios.jpg',
            'genre_id' => 4,
            'author_id' => 4
        ]);

        Book::create([
            'title' => 'Murder on the Orient Express',
            'description' => 'Detective Herucle Poirot investigates the murder of a wealthy American businessman.',
            'price' => 95000,
            'stock' => 8,
            'cover_photo' => 'murder_orient_express.jpg',
            'genre_id' => 5,
            'author_id' => 5
        ]);
    }
}
