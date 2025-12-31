@extends('layouts.app')

@section('content')
    <h1>Wijzig FAQ Categorie</h1>

    <form action="{{ route('faq.admin.update_category', $category) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Categorie naam:</label>
            <input type="text" id="name" name="name" value="{{ $category->name }}" required>
        </div>

        <button type="submit">Bijwerken</button>
    </form>
@endsection
