@extends('layouts.app')

@section('content')
    <h1>Nieuwtjes</h1>

    @foreach($newsItems as $item)
        <div>
            <h2><a href="{{ route('news.show', $item) }}">{{ $item->title }}</a></h2>
            <p>{{ $item->published_at->format('d-m-Y') }}</p>
            @if($item->image)
                <img src="{{ asset('storage/' . $item->image) }}" width="200">
            @endif
            <p>{{ Str::limit($item->content, 100) }}</p>
        </div>
    @endforeach
@endsection
