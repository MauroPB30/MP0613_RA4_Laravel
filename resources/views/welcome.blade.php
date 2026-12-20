@extends('Layouts.master')

@section('title', 'Movies List')

@section('content')
    <h1 class="mt-4">Lista de Peliculas</h1>
    <ul class="list-group mb-4" style="max-width: 400px;">
        <li class="list-group-item"><a href="/filmout/oldFilms">Pelis antiguas</a></li>
        <li class="list-group-item"><a href="/filmout/newFilms">Pelis nuevas</a></li>
        {{-- <li class="list-group-item"><a href="/filmout/films">Pelis</a></li> --}}
        <li class="list-group-item"><a href="/filmout/countFilms">Contar pelis</a></li>
        <li class="list-group-item"><a href="/filmout/sortFilms">Pelis ordenadas por año</a></li>
        <li class="list-group-item"><a href="/filmout/filmsByYear">Pelis por año</a></li>
        <li class="list-group-item"><a href="/filmout/filmsByGenre">Pelis por género</a></li>
    </ul>

    <h2 class="mt-4">Añadir Película</h2>

    @if(session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('film') }}" method="POST" class="p-4 mb-5 border rounded bg-light" style="max-width: 500px;">
        @csrf
        <div class="form-group">
            <label for="name">Nombre</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>

        <div class="form-group">
            <label for="year">Año</label>
            <input type="number" class="form-control" id="year" name="year" required>
        </div>

        <div class="form-group">
            <label for="genre">Género</label>
            <input type="text" class="form-control" id="genre" name="genre" required>
        </div>

        <div class="form-group">
            <label for="country">País</label>
            <input type="text" class="form-control" id="country" name="country" required>
        </div>

        <div class="form-group">
            <label for="duration">Duración (min)</label>
            <input type="number" class="form-control" id="duration" name="duration" required>
        </div>

        <div class="form-group">
            <label for="img_url">Imagen URL</label>
            <input type="text" class="form-control" id="img_url" name="img_url" required>
        </div>

        <button type="submit" class="btn btn-primary">Enviar</button>
    </form>
@endsection