@extends('layouts.app')

@section('title', 'login')

@section('content')
    <h1>Login</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif


    <form action="{{ route('login.store') }}" method="POST">
    @csrf

    <label for="email">Your email</label>
    <input type="email" id="email" name="email" value="{{ old('email') }}">

    <label for="password">Password</label>
    <input type="password" id="password" name="password">

        <div style="display: flex; align-items: center; gap: 10px;">
            <input type="submit" value="Login">
            <a href="{{ route('password.request') }}">Forgot your password?</a>
        </div>

    </form>
@endsection

