@extends('layouts.app')

@section('title', 'Dashboard Admins')

@section('content')
    <h1>Admin Dashboard</h1>

    <!-- Gebruikers overzicht -->
    <h2>Gebruikers</h2>
    <table border="1" cellpadding="5" cellspacing="0" style="width:100%; border-collapse: collapse;">
        <thead>
        <tr>
            <th>ID</th>
            <th>Naam</th>
            <th>Email</th>
            <th>Admin</th>
            <th>Acties</th>
        </tr>
        </thead>
        <tbody>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->is_admin ? 'Ja' : 'Nee' }}</td>
                <td>
                    @if($user->id !== Auth::id())
                        <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit">
                                {{ $user->is_admin ? 'Rechten afnemen' : 'Maak admin' }}
                            </button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        Nieuwe gebruiker aanmaken
    </a>

    <!-- Nieuwtjes overzicht -->
    <h2 style="margin-top: 30px;">Nieuwtjes beheer</h2>
    <a href="{{ route('news.create') }}" style="display:inline-block; margin-bottom: 10px;">Nieuw nieuwsitem toevoegen</a>

    <table border="1" cellpadding="5" cellspacing="0" style="width:100%; border-collapse: collapse;">
        <thead>
        <tr>
            <th>ID</th>
            <th>Titel</th>
            <th>Publicatiedatum</th>
            <th>Afbeelding</th>
            <th>Acties</th>
        </tr>
        </thead>
        <tbody>
        @foreach($newsItems as $news)
            <tr>
                <td>{{ $news->id }}</td>
                <td>{{ $news->title }}</td>
                <td>{{ $news->published_at->format('d-m-Y') }}</td>
                <td>
                    @if($news->image)
                        <img src="{{ asset('storage/' . $news->image) }}" width="100">
                    @else
                        -
                    @endif
                </td>
                <td>
                    <a href="{{ route('news.edit', $news) }}" style="margin-right:5px;">Bewerken</a>
                    <form action="{{ route('news.destroy', $news) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Weet je zeker dat je dit nieuwsitem wilt verwijderen?')">Verwijderen</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection

