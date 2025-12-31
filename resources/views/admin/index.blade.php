<h1>Beheer Nieuwtjes</h1>
<a href="{{ route('news.create') }}">Nieuw Nieuwsitem toevoegen</a>

@foreach($newsItems as $item)
    <div>
        <h2>{{ $item->title }}</h2>
        <a href="{{ route('news.edit', $item) }}">Bewerken</a>
        <form method="POST" action="{{ route('news.destroy', $item) }}" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Verwijderen</button>
        </form>
    </div>
@endforeach
