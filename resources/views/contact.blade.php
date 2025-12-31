@extends('layouts.app')

@section('content')
    <h1>Contact</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('contact.submit') }}">
        @csrf
        <div>
            <label for="name">Naam:</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}">
            @error('name') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}">
            @error('email') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="message">Bericht:</label>
            <textarea name="message" id="message">{{ old('message') }}</textarea>
            @error('message') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Verstuur</button>
    </form>
@endsection
