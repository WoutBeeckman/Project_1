<h1>{{ $newsItem->title }}</h1>
<p>{{ $newsItem->published_at->format('d-m-Y') }}</p>
@if($newsItem->image)
    <img src="{{ asset('storage/' . $newsItem->image) }}">
@endif
<p>{{ $newsItem->content }}</p>
