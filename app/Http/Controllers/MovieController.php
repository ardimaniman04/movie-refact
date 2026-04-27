<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMovieRequest;
use App\Http\Requests\UpdateMovieRequest;
use App\Models\Movie;
use App\Models\Category;
use App\Services\MovieService;

class MovieController extends Controller
{
    public function __construct(
        protected MovieService $movieService
    ) {}

    public function index()
    {
        $movies = $this->movieService->getAllMoviesPaginated(6, request('search'));

        return view('homepage', compact('movies'));
    }

    public function detail(Movie $movie)
    {
        return view('detail', compact('movie'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('input', compact('categories'));
    }

    public function store(StoreMovieRequest $request)
    {
        $this->movieService->createMovie($request->validated(), $request->file('foto_sampul'));

        return redirect()->route('movies.index')->with('success', 'Data berhasil disimpan');
    }

    public function data()
    {
        $movies = $this->movieService->getAllMoviesWithCategoryPaginated(10);

        return view('data-movies', compact('movies'));
    }

    public function edit(Movie $movie)
    {
        $categories = Category::all();

        return view('form-edit', compact('movie', 'categories'));
    }

    public function update(UpdateMovieRequest $request, Movie $movie)
    {
        $this->movieService->updateMovie($movie, $request->validated(), $request->file('foto_sampul'));

        return redirect()->route('movies.data')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(Movie $movie)
    {
        $this->movieService->deleteMovie($movie);

        return redirect()->route('movies.data')->with('success', 'Data berhasil dihapus');
    }
}
