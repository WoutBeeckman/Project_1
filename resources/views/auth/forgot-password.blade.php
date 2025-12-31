@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
    <h1>Reset Password</h1>

    @if (session('status'))
        <div>{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <label for="email">Your Email</label>
        <input type="email" id="email" name="email" required>

        <button type="submit">Send Password Reset Link</button>
    </form>
@endsection
