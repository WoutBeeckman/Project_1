@extends('layouts.app')

@section('title', 'Nieuwe FAQ aanmaken')

@section('content')
    <h1>Nieuw FAQ-item toevoegen</h1>

    <form action="{{ route('faq.admin.store') }}" method="POST">
        @csrf

        <label for="faq_category_id">Categorie:</label>
        <select name="faq_category_id" id="faq_category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <label for="question">Vraag:</label>
        <input type="text" name="question" id="question" required>

        <label for="answer">Antwoord:</label>
        <textarea name="answer" id="answer" rows="5" required></textarea>

        <button type="submit">Opslaan</button>
    </form>
@endsection
