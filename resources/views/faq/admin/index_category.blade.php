@extends('layouts.app')

@section('title', 'FAQ Categorieën')

@section('content')
    <h1>FAQ Categorieën</h1>

    <a href="{{ route('faq.admin.create_category') }}">Nieuwe categorie toevoegen</a>

    <ul>
        @foreach($categories as $category)
            <li>
                {{ $category->name }}
                <a href="{{ route('faq.admin.edit_category', $category) }}">Bewerken</a>
                <form action="{{ route('faq.admin.destroy_category', $category) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Weet je het zeker?')">Verwijderen</button>
                </form>
            </li>
        @endforeach
    </ul>
@endsection

