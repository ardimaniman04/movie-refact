<?php

namespace App\Services;

use App\Models\Movie;
use App\Repositories\Interfaces\MovieRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MovieService
{
    public function __construct(
        protected MovieRepositoryInterface $movieRepository
    ) {}

    public function getAllMoviesPaginated(int $perPage = 6, ?string $search = null): LengthAwarePaginator
    {
        return $this->movieRepository->getAllPaginated($perPage, $search);
    }

    public function getAllMoviesWithCategoryPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return $this->movieRepository->getAllWithCategoryPaginated($perPage);
    }

    public function createMovie(array $data, ?UploadedFile $photo): Movie
    {
        if ($photo) {
            $data['foto_sampul'] = $this->handleFileUpload($photo);
        }

        return $this->movieRepository->create($data);
    }

    public function updateMovie(Movie $movie, array $data, ?UploadedFile $photo): bool
    {
        if ($photo) {
            $this->deleteFile($movie->foto_sampul);
            $data['foto_sampul'] = $this->handleFileUpload($photo);
        }

        return $this->movieRepository->update($movie, $data);
    }

    public function deleteMovie(Movie $movie): bool
    {
        $this->deleteFile($movie->foto_sampul);
        return $this->movieRepository->delete($movie);
    }

    private function handleFileUpload(UploadedFile $photo): string
    {
        $fileName = Str::uuid()->toString() . '.' . $photo->getClientOriginalExtension();
        $photo->move(public_path('images'), $fileName);
        return $fileName;
    }

    private function deleteFile(?string $fileName): void
    {
        if ($fileName && File::exists(public_path('images/' . $fileName))) {
            File::delete(public_path('images/' . $fileName));
        }
    }
}
