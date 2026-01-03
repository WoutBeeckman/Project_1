@extends('layouts.app')

@section('title', 'Profiel bewerken')

@section('content')
    <h1>Profiel bewerken</h1>

    <!-- Formulier voor profielgegevens inclusief profielfoto -->
    <form action="{{ route('profiles.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Naam -->
        <label for="name">Naam</label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}">
        @error('name')
        <p class="text-red-500">{{ $message }}</p>
        @enderror

        <!-- Username -->
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}">
        @error('username')
        <p class="text-red-500">{{ $message }}</p>
        @enderror

        <!-- Geboortedatum -->
        <label for="birthday">Geboortedatum</label>
        <input type="date" id="birthday" name="birthday"
               value="{{ old('birthday', $user->birthday ? $user->birthday->format('Y-m-d') : '') }}">

        @error('birthday')
        <p class="text-red-500">{{ $message }}</p>
        @enderror

        <!-- Persoonlijke tekst -->
        <label for="personal_text">Persoonlijke tekst</label>
        <textarea name="personal_text" id="personal_text" rows="5">{{ old('personal_text', $user->personal_text) }}</textarea>
        @error('personal_text')
        <p class="text-red-500">{{ $message }}</p>
        @enderror

        <!-- Profielfoto upload -->
        <label for="profile_photo">Upload je profielfoto</label>
        <input type="file" name="profile_photo" id="profile_photo">
        @error('profile_photo')
        <p class="text-red-500">{{ $message }}</p>
        @enderror

        <button type="submit" class="px-4 py-2 bg-black text-white rounded hover:bg-gray-800">Opslaan</button>
    </form>
@endsection
