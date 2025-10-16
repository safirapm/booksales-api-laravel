<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Author::create([
            'name' => 'George Orwell',
            'description' => 'George Orwell work is characterised by lucid prose, social criticism, opposition to all totalitarianism, and support of democratic socialism.'
        ]);

        Author::create([
            'name' => 'Matt Haigh',
            'description' => 'Matt Haig is an English author and journalist. He has written both fiction and non-fiction books for children and adults, often in the speculative fiction genre.'
        ]);

        Author::create([
            'name' => 'R. J. Palacio',
            'description' => 'R. J. Palacio is an American author of several novels for children, including the best-selling Wonder.',
        ]);

        Author::create([
            'name' => 'James Clear',
            'description' => 'James Clear is a writer and speaker. He is the author of the #1 New York Times bestseller Atomic Habits and the popular 3-2-1 newsletter.'
        ]);

        Author::create([
            'name' => 'Agatha Christie',
            'description' => 'Dame Agatha Mary Clarissa Christie, Lady Mallowan, was an English author, widely regarded as one of the greatest writers, particularly in the mystery genre.'
        ]);
    }
}
