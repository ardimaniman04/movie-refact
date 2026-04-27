<?php

namespace App\Repositories;

use App\Models\Movie;
use App\Repositories\Interfaces\MovieRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MovieRepository implements MovieRepositoryInterface
{
    public function getAllPaginated(int $perPage = 6, ?string $search = null): LengthAwarePaginator
    {
        return Movie::latest()
            ->when($search, function ($query, $search) {
                $query->where('judul', 'like', "%{$search}%")
                    ->orWhere('sinopsis', 'like', "%{$search}%");
            })
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getAllWithCategoryPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return Movie::with('category')->latest()->paginate($perPage);
    }

    public function getById(string $id): ?Movie
    {
        return Movie::find($id);
    }

    public function create(array $data): Movie
    {
        return Movie::create($data);
    }

    public function update(Movie $movie, array $data): bool
    {
        return $movie->update($data);
    }

    public function delete(Movie $movie): bool
    {
        return $movie->delete();
    }
}
