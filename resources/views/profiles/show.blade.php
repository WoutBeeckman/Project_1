@extends('layouts.app')

@section('title', $user->username ?? $user->name)

@section('content')
    <h1>{{ $user->username ?? $user->name }}</h1>

    <p>Email: {{ $user->email }}</p>
    <p>Verjaardag: {{ $user->birthday ? \Carbon\Carbon::parse($user->birthday)->format('d-m-Y') : 'Niet beschikbaar' }}</p>

    @if($user->profile_photo)
        <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Profielfoto" width="200">
    @endif

    <p>{{ $user->personal_text ?? 'Geen persoonlijke tekst toegevoegd.' }}</p>


    <a href="{{ route('profiles.edit') }}"
       class="px-4 py-2 bg-black text-white rounded hover:bg-gray-800">
        Profiel bewerken
    </a>

@endsection
