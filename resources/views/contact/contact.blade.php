@extends('layouts.app')

@section('content')
    <h1>Contact</h1>

    <form method="POST" action="{{ route('contact.submit') }}">
        @csrf

        <input type="text" name="name" placeholder="Naam" required>
        <br>

        <input type="email" name="email" placeholder="E-mail" required>
        <br>

        <textarea name="message" placeholder="Bericht" required></textarea>
        <br>

        <button type="submit">Verstuur</button>
    </form>
@endsection
