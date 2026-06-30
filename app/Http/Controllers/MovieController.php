<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $query = Movie::query();

        if ($request->filled('buscar')) {
            $busqueda = $request->buscar;
            $query->where(function ($q) use ($busqueda) {
                $q->where('title', 'like', "%{$busqueda}%")
                  ->orWhere('genre', 'like', "%{$busqueda}%");
            });
        }
        $movies = $query->latest()->paginate(8);

        return view('movies.index', compact('movies'));
    }

    public function show(Movie $movie)
    {
        $movie->load('reviews.user');

        return view('movies.show', compact('movie'));
    }
}
