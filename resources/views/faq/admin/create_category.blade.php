@extends('layouts.app')

@section('content')
    <h1>Nieuwe FAQ Categorie toevoegen</h1>

    <form action="{{ route('faq.admin.store_category') }}" method="POST">
        @csrf

        <label for="name">Categorie naam:</label>
        <input type="text" name="name" id="name" required>

        <button type="submit" style="margin-top: 10px;">Opslaan</button>
    </form>

    <a href="{{ route('faq.admin.index') }}" style="display:block; margin-top:20px;">Terug naar FAQ beheer</a>
@endsection
