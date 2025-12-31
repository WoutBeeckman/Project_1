@extends('layouts.app')

@section('content')
    <h1>Nieuwsitems</h1>

    <a href="{{ route('news.create') }}">Nieuw nieuwsitem toevoegen</a>

    <table>
        <thead>
        <tr>
            <th>Titel</th>
            <th>Datum</th>
            <th>Acties</th>
        </tr>
        </thead>
        <tbody>
        @foreach($newsItems as $item)
            <tr>
                <td>{{ $item->title }}</td>
                <td>{{ $item->published_at }}</td>
                <td>
                    <a href="{{ route('news.edit', $item->id) }}">Bewerken</a>
                    <form action="{{ route('news.destroy', $item->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Verwijderen</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
