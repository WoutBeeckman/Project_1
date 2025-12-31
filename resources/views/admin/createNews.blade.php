@extends('layouts.app')

@section('title', 'Nieuw nieuwsitem toevoegen')

@section('content')
    <h1>Nieuw nieuwsitem toevoegen</h1>

    <form method="POST" action="{{ route('news.store') }}" enctype="multipart/form-data">
        @csrf

        <label>Titel:</label><br>
        <input type="text" name="title" value="{{ old('title') }}" required><br><br>

        <label>Content:</label><br>
        <textarea name="content" rows="5" required>{{ old('content') }}</textarea><br><br>

        <label>Publicatiedatum:</label><br>
        <input type="date" name="published_at" value="{{ old('published_at') ?? date('Y-m-d') }}" required><br><br>

        <label>Afbeelding:</label><br>
        <input type="file" name="image"><br><br>

        <button type="submit">Opslaan</button>
    </form>
@endsection
