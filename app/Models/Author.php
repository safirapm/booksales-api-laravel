<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    private $authors = [
        [
            'id' => 1,
            'author' => 'George Orwell'
        ],
        [
            'id' => 2,
            'author' => 'Matt Haigh'
        ],
        [
            'id' => 3,
            'author' => 'R. J. Palacio'
        ],
        [
            'id' => 4,
            'author' => 'James Clear'
        ],
        [
            'id' => 5,
            'author' => 'Agatha Christie'
        ],
    ];

    public function getAuthors()
    {
        return $this->authors;
    }
}
