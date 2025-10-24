<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::orderBy('release_date', 'desc')->paginate(10);
        return view('movies.index', compact('movies'));
    }


        public function dashboard()
        {
            $moviesCount = Movie::count();

            $averageRating = Movie::avg('rating');

            $genresCount = Movie::distinct('genre')->count('genre');

            $recentMovies = Movie::latest()->take(5)->get();
            $recentMoviesCount = $recentMovies->count();

            return view('dashboard', compact(
                'moviesCount',
                'averageRating',
                'genresCount',
                'recentMoviesCount',
                'recentMovies'
            ));
        }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('movies.create');
    }


    protected function generateUniqueSlug($title, $movieId = null)
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        // Check if the slug exists in the database
        while (Movie::where('slug', $slug)
            ->when($movieId, fn($q) => $q->where('id', '!=', $movieId))
            ->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'synopsis' => 'nullable|string',
            'genre' => 'required|string|max:100',
            'director' => 'required|string|max:100',
            'release_date' => 'required|date',
            'rating' => 'nullable|numeric|min:0|max:10',
            'duration_minutes' => 'nullable|integer|min:1',
            'poster_image' => 'nullable|max:255',
        ]);

        $data['slug'] = $this->generateUniqueSlug($data['title']);

        // // Handle poster image upload
        // if ($request->hasFile('poster_image')) {
        //     $data['poster_image'] = $request->file('poster_image')->store('posters', 'public');
        // }

        Movie::create($data);

        return redirect()->route('movies.index')->with('success', 'Movie created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        return view('movies.show', compact('movie'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Movie $movie)
    {
        return view('movies.edit', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Movie $movie)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'synopsis' => 'nullable|string',
            'genre' => 'required|string|max:100',
            'director' => 'required|string|max:100',
            'release_date' => 'required|date',
            'rating' => 'nullable|numeric|min:0|max:10',
            'duration_minutes' => 'nullable|integer|min:1',
            'poster_image' => 'nullable|url|max:255',
        ]);

         $data['slug'] = $this->generateUniqueSlug($data['title'], $movie->id);

        // Handle poster image upload
        // if ($request->hasFile('poster_image')) {
        //     if ($movie->poster_image && Storage::disk('public')->exists($movie->poster_image)) {
        //         Storage::disk('public')->delete($movie->poster_image);
        //     }
        //     $data['poster_image'] = $request->file('poster_image')->store('posters', 'public');
        // }

        $movie->update($data);

        return redirect()->route('movies.index')->with('success', 'Movie updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movie $movie)
    {
        // if ($movie->poster_image && Storage::disk('public')->exists($movie->poster_image)) {
        //     Storage::disk('public')->delete($movie->poster_image);
        // }

        $movie->delete();

        return redirect()->route('movies.index')->with('success', 'Movie deleted successfully.');
    }
}
