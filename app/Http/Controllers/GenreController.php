<?php

namespace App\Http\Controllers;

use App\Models\Genre;

class GenreController extends Controller
{
    // Show all genres
    public function index()
    {
        $genres = Genre::withCount('performances')
            ->orderBy('name')
            ->get();

        return view('genres.index', compact('genres'));
    }

    // Show one genre and its performances
    public function show(Genre $genre)
    {
        $genre->load([
            'performances' => function ($query) {
                $query->orderBy('title');
            }
        ]);

        return view('genres.show', compact('genre'));
    }
}