@extends('layouts.app')

@section('title', 'Nieuwe gebruiker aanmaken')

@section('content')
    <h1>Nieuwe gebruiker aanmaken</h1>

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div>
            <label>Naam</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>
        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div>
            <label>Wachtwoord</label>
            <input type="password" name="password" required>
        </div>
        <div>
            <label>Bevestig wachtwoord</label>
            <input type="password" name="password_confirmation" required>
        </div>
        <div>
            <label>Admin?</label>
            <input type="checkbox" name="is_admin" value="1">
        </div>
        <button type="submit">Maak gebruiker</button>
    </form>
@endsection
