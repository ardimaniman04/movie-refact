<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMovieRequest;
use App\Http\Requests\UpdateMovieRequest;
use App\Models\Movie;
use App\Models\Category;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::latest()
            ->when(request('search'), function ($query, $search) {
                $query->where('judul', 'like', "%{$search}%")
                    ->orWhere('sinopsis', 'like', "%{$search}%");
            })
            ->paginate(6)
            ->withQueryString();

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
        $data = $request->validated();
        $photo = $request->file('foto_sampul');
        $fileName = Str::uuid()->toString() . '.' . $photo->getClientOriginalExtension();
        $photo->move(public_path('images'), $fileName);

        $data['foto_sampul'] = $fileName;
        Movie::create($data);

        return redirect()->route('movies.index')->with('success', 'Data berhasil disimpan');
    }

    public function data()
    {
        $movies = Movie::with('category')->latest()->paginate(10);

        return view('data-movies', compact('movies'));
    }

    public function form_edit(Movie $movie)
    {
        $categories = Category::all();

        return view('form-edit', compact('movie', 'categories'));
    }

    public function update(UpdateMovieRequest $request, Movie $movie)
    {
        $data = $request->validated();

        if ($request->hasFile('foto_sampul')) {
            $photo = $request->file('foto_sampul');
            $fileName = Str::uuid()->toString() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('images'), $fileName);

            if ($movie->foto_sampul && File::exists(public_path('images/' . $movie->foto_sampul))) {
                File::delete(public_path('images/' . $movie->foto_sampul));
            }

            $data['foto_sampul'] = $fileName;
        }

        $movie->update($data);

        return redirect()->route('movies.data')->with('success', 'Data berhasil diperbarui');
    }

    public function delete(Movie $movie)
    {
        if ($movie->foto_sampul && File::exists(public_path('images/' . $movie->foto_sampul))) {
            File::delete(public_path('images/' . $movie->foto_sampul));
        }

        $movie->delete();

        return redirect()->route('movies.data')->with('success', 'Data berhasil dihapus');
    }
}
