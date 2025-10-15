<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    private $genres = [
        [
            'id' => 1,
            'genre' => 'Dystopia'
        ],
        [
            'id' => 2,
            'genre' => 'Fiction'
        ],
        [
            'id' => 3,
            'genre' => 'Non-Fiction'
        ],
        [
            'id' => 4,
            'genre' => 'Romance'
        ],
        [
            'id' => 5,
            'genre' => 'Mystery'
        ],
    ];

    public function getGenres()
    {
        return $this->genres;
    }
}
