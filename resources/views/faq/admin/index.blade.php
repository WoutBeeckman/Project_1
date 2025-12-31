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
            <h2>{{ $category->name }}</h2>

            <ul>
                @foreach($category->items as $item)
                    <li style="margin-bottom: 10px;">
                        <strong>{{ $item->question }}</strong>
                        <p>{{ $item->answer }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
@endsection
