<?php

namespace App\Repositories\Interfaces;

use App\Models\Movie;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface MovieRepositoryInterface
{
    public function getAllPaginated(int $perPage = 6, ?string $search = null): LengthAwarePaginator;
    public function getAllWithCategoryPaginated(int $perPage = 10): LengthAwarePaginator;
    public function getById(string $id): ?Movie;
    public function create(array $data): Movie;
    public function update(Movie $movie, array $data): bool;
    public function delete(Movie $movie): bool;
}
