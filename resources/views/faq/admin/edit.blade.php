@extends('layouts.app')

@section('content')
    <h1>FAQ bewerken</h1>

    <form method="POST" action="{{ route('faq.admin.update', $item) }}">
        @csrf
        @method('PUT')

        <label>Categorie</label>
        <select name="faq_category_id">
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    @selected($item->faq_category_id == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label>Vraag</label>
        <input type="text" name="question" value="{{ old('question', $item->question) }}">

        <label>Antwoord</label>
        <textarea name="answer">{{ old('answer', $item->answer) }}</textarea>

        <button type="submit">Opslaan</button>
    </form>
@endsection
