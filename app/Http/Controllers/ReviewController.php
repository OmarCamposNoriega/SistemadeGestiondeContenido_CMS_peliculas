<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Movie;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(ReviewRequest $request, Movie $movie)
    {
        if ($movie->reviews()->where('user_id', auth()->id())->exists()) {
            return back()->withErrors(['comment' => 'Ya has enviado una reseña para esta película.']);
        }

        $validated = $request->validated();

        $movie->reviews()->create([
            'user_id' => auth()->id(),
            'comment' => $validated['comment'],
            'rating'  => $validated['rating'],
        ]);

        return back()->with('success', 'Reseña enviada correctamente');
    }
}
