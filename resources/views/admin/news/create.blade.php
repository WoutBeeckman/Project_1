@extends('layouts.app')

@section('content')
    <h1>Nieuw Nieuwsitem</h1>

    <form action="{{ route('news.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="title">Titel</label>
        <input type="text" name="title" id="title" value="{{ old('title') }}" required>

        <label for="content">Inhoud</label>
        <textarea name="content" id="content" rows="5" required>{{ old('content') }}</textarea>

        <label for="published_at">Publicatiedatum</label>
        <input type="datetime-local" name="published_at" id="published_at" value="{{ old('published_at') }}" required>

        <label for="image">Afbeelding</label>
        <input type="file" name="image" id="image">

        <button type="submit">Opslaan</button>
    </form>
@endsection
