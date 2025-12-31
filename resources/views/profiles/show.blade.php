@extends('layouts.app')

@section('title', $user->username ?? $user->name)

@section('content')
    <h1>{{ $user->username ?? $user->name }}</h1>

    <p>Email: {{ $user->email }}</p>
    <p>Verjaardag: {{ $user->birthday ?? 'Niet beschikbaar, waarschijnlijk nooit geboren en dus onsterfelijk' }}</p>

    @if($user->profile_photo)
        <img src="{{ asset($user->profile_photo) }}" alt="Profielfoto" width="200">
    @endif

@endsection
