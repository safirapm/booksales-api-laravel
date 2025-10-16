<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    protected $table = 'genres';
    // private $genres = [
    //     [
    //         'name' => 'Dystopia',
    //         'description' => 'A genre of an imagined world or society in which people lead wretched, dehumanized, fearful lives.'
    //     ],
    //     [
    //         'name' => 'Fiction',
    //         'description' => 'A literary work based on imagination and not necessarily on facts.'
    //     ],
    //     [
    //         'name' => 'Non-Fiction',
    //         'description' => 'A literary work based on facts and real events.'
    //     ],
    //     [
    //         'name' => 'Romance',
    //         'description' => 'A genre that primarily focuses on the relationship and romantic love between two people.'
    //     ],
    //     [
    //         'name' => 'Mystery',
    //         'description' => 'A genre where the nature of an event, usually a murder or other crime, remains mysterious until the end of the story.'
    //     ],
    // ];

    // public function getGenres()
    // {
    //     return $this->genres;
    // }
}
