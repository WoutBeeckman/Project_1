@extends('layouts.app')

@section('content')
    <h1>FAQ</h1>

    @auth
        @if(Auth::user()->is_admin)
            <div style="margin-bottom: 20px;">
                <a href="{{ route('faq.admin.create_category') }}" style="margin-right: 10px;">Nieuwe categorie toevoegen</a>
                <a href="{{ route('faq.admin.create') }}">Nieuw FAQ item toevoegen!</a>
            </div>
            <hr>
        @endif
    @endauth

    @foreach($categories as $category)
        <div style="margin-bottom: 30px;">
            <h2>
                {{ $category->name }}

                @auth
                    @if(Auth::user()->is_admin)
                        <!-- Alleen admins kunnen bewerken/verwijderen -->
                        <a href="{{ route('faq.admin.edit_category', $category) }}" style="margin-left: 10px;">Bewerken</a>

                        <form action="{{ route('faq.admin.destroy_category', $category) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Weet je het zeker?')">Verwijderen</button>
                        </form>
                    @endif
                @endauth
            </h2>

            <ul>
                @foreach($category->items as $item)
                    <li style="margin-bottom: 10px;">
                        <strong>{{ $item->question }}</strong>
                        <p>{{ $item->answer }}</p>

                        @auth
                            @if(Auth::user()->is_admin)
                                <!-- Admin kan FAQ items ook bewerken/verwijderen -->
                                <a href="{{ route('faq.admin.edit', $item) }}" style="margin-right: 5px;">Bewerken</a>
                                <form action="{{ route('faq.admin.destroy', $item) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Weet je het zeker?')">Verwijderen</button>
                                </form>
                            @endif
                        @endauth
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach

@endsection
