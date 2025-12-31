<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NewsItem;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index()
    {
        $newsItems = NewsItem::orderBy('published_at', 'desc')->get();
        return view('news.index', compact('newsItems'));
    }

    public function show(NewsItem $newsItem)
    {
        return view('news.show', compact('newsItem'));
    }

    // Admin
    public function adminIndex()
    {
        $newsItems = NewsItem::orderBy('published_at', 'desc')->get();
        return view('admin.news.index', compact('newsItems'));
    }


    public function create()
    {
        // ./admin/news/create
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'published_at' => 'required|date',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('news_images', 'public');
        }

        NewsItem::create($validated);

        return redirect()->route('news.admin.index')->with('success', 'Nieuwsitem toegevoegd');
    }

    public function edit(NewsItem $newsItem)
    {
        return view('admin.news.edit', compact('newsItem'));
    }

    public function update(Request $request, NewsItem $newsItem)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'published_at' => 'required|date',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($newsItem->image) {
                Storage::disk('public')->delete($newsItem->image);
            }
            $validated['image'] = $request->file('image')->store('news_images', 'public');
        }

        $newsItem->update($validated);

        return redirect()->route('news.admin.index')->with('success', 'Nieuwsitem bijgewerkt');
    }

    public function destroy(NewsItem $newsItem)
    {
        if ($newsItem->image) {
            Storage::disk('public')->delete($newsItem->image);
        }
        $newsItem->delete();

        return redirect()->route('news.admin.index')->with('success', 'Nieuwsitem verwijderd');
    }
}
