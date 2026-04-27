@extends('layout.template')

@section('title', 'Homepage')

@section('content')

<h1>Popular Movie</h1>
<div class="row">
    @forelse ($movies as $movie)
        @include('partials.movie-card', ['movie' => $movie])
    @empty
        <div class="col-12 text-center my-5">
            <h5 class="text-muted">Maaf, film tidak ditemukan.</h5>
        </div>
    @endforelse
    <div class="d-flex justify-content-center">
        {{ $movies->links() }}
    </div>
</div>
@endsection