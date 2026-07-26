<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MovieRequest;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMovieController extends Controller
{
    public function index(Request $request)
    {
        $query = Movie::withTrashed();

        if ($request->filled('buscar')) {
            $query->where('title', 'like', '%' . $request->buscar . '%');
        }

        $movies = $query->latest()->paginate(15);

        return view('admin.movies.index', compact('movies'));
    }

    public function create()
    {
        return view('admin.movies.create');
    }

    public function store(MovieRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('movies', 'public');
        }

        Movie::create($data);

        return redirect()->route('admin.dashboard')->with('success', 'Película creada correctamente');
    }

    public function edit(Movie $movie)
    {
        return view('admin.movies.edit', compact('movie'));
    }

    public function update(MovieRequest $request, Movie $movie)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($movie->image) {
                Storage::disk('public')->delete($movie->image);
            }
            $data['image'] = $request->file('image')->store('movies', 'public');
        }

        $movie->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Película actualizada correctamente');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Película eliminada');
    }

    public function restore(Movie $movie)
    {
        $movie->restore();

        return redirect()->route('admin.dashboard')->with('success', 'Película restaurada');
    }
}
