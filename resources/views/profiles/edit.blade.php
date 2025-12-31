@extends('layouts.app')

@section('content')
    <h1>Profiel bewerken</h1>

    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Naam</label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}">

        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}">

        <label for="birthday">Geboortedatum</label>
        <input type="date" id="birthday" name="birthday" value="{{ old('birthday', $user->birthday) }}">



        <label for="personal_text">Persoonlijke tekst</label>
        <textarea name="personal_text" id="personal_text" rows="5">{{ old('personal_text', $user->personal_text) }}</textarea>

        <button type="submit">Opslaan</button>
    </form>

    <form action="{{ route('profile.update_file') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <label for="personal_file">Upload je profielfoto:</label>
        <input type="file" name="personal_file" id="personal_file">
        <button type="submit">Opslaan</button>
    </form>



@endsection
