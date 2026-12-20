@extends('layouts.master')

@section('title', $title)

@section('content')
    <h1 class="mb-3">{{ $title }}</h1>
    <div class="alert alert-info">
        Número total de películas: <strong>{{ $totalFilms }}</strong>
    </div>
    <a href="/" class="btn btn-secondary mt-2">Volver al inicio</a>
@endsection