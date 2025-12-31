@extends('layouts.app')

@section('content')
    <h1>Nieuwsitem Bewerken</h1>

    <form action="{{ route('news.update', $newsItem->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="title">Titel</label>
        <input type="text" name="title" id="title" value="{{ old('title', $newsItem->title) }}" required>

        <label for="content">Inhoud</label>
        <textarea name="content" id="content" rows="5" required>{{ old('content', $newsItem->content) }}</textarea>

        <label for="published_at">Publicatiedatum</label>
        <input type="datetime-local" name="published_at" id="published_at" value="{{ old('published_at', $newsItem->published_at->format('Y-m-d\TH:i')) }}" required>

        <label for="image">Afbeelding</label>
        <input type="file" name="image" id="image">
        @if($newsItem->image)
            <p>Huidige afbeelding: <img src="{{ asset('storage/'.$newsItem->image) }}" alt="" width="100"></p>
        @endif

        <button type="submit">Opslaan</button>
    </form>
@endsection
