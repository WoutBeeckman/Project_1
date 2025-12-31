@extends('layouts.app')

@section('content')
    <h1>FAQ Categorieën</h1>

    <a href="{{ route('admin.faq.categories.create') }}">Categorie toevoegen</a>

    <ul>
        @foreach($categories as $category)
            <li>
                {{ $category->name }}
                <a href="{{ route('admin.faq.categories.edit', $category) }}">Bewerk</a>
            </li>
        @endforeach
    </ul>
@endsection
