<!--Gebruikgemaakt van de voorbeeldoplossing voor Basic Auth van dit vak: https://github.com/EHB-MCT/back-end-exercises-basic-auth-->

<!--View voor register form-->
@extends('layouts.app')

@section('title', 'Registreren')

@section('content')
    <form method="POST" action="{{ route('register.store') }}">
        <!--CSRF token-->
        @csrf

        <!--old() voor onthouden vorige input (na error)-->

        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li> {{-- XSS veilig --}}
                    @endforeach
                </ul>
            </div>
        @endif

        <div>
            <label>Naam</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div>
            <label>Email</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div>
            <label>Wachtwoord</label><br>
            <input type="password" name="password" required minlength="8">
        </div>

        <div>
            <label>Bevestig wachtwoord</label><br>
            <input type="password" name="password_confirmation" required minlength="8">
        </div>

        <button type="submit">Registreren</button>
    </form>
@endsection


