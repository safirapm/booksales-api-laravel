<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Genre::create([
            'name' => 'Dystopia',
            'description' => 'A genre of an imagined world or society in which people lead wretched, dehumanized, fearful lives.'
        ]);

        Genre::create([
            'name' => 'Fiction',
            'description' => 'A literary work based on imagination and not necessarily on facts.'
        ]);

        Genre::create([
            'name' => 'Non-Fiction',
            'description' => 'A literary work based on facts and real events.'
        ]);

        Genre::create([
            'name' => 'Romance',
            'description' => 'A genre that primarily focuses on the relationship and romantic love between two people.'
        ]);

        Genre::create([
            'name' => 'Mystery',
            'description' => 'A genre where the nature of an event, usually a murder or other crime, remains mysterious until the end of the story.'
        ]);
    }
}
