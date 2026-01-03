<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NewsItem;
use Illuminate\Support\Facades\Storage;

// Beheren van newsitems
class NewsController extends Controller
{
    // Show alle newsitems
    public function index()
    {
        $newsItems = NewsItem::orderBy('published_at', 'desc')->get();
        return view('news.index', compact('newsItems'));
    }

    // Toon detailpagina van 1 news item
    public function show(NewsItem $newsItem)
    {
        return view('news.show', compact('newsItem'));
    }

    // Admin overzicht
    public function adminIndex()
    {
        $newsItems = NewsItem::orderBy('published_at', 'desc')->get();
        return view('admin.news.index', compact('newsItems'));
    }

    // creëren newsitem, formulier
    public function create()
    {
        // ./admin/news/create
        return view('admin.news.create');
    }

    // Verwekren formulier

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'published_at' => 'required|date',
            'image' => 'nullable|image|max:2048'
        ]);
       // Opslaan afbeedling (als die werd meegegeven)
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('news_images', 'public');
        }
        // Opslaan in db
        NewsItem::create($validated);

        return redirect()->route('news.admin.index')->with('success', 'Nieuwsitem toegevoegd');
    }
    // formulier voor updaten newsitem
    public function edit(NewsItem $newsItem)
    {
        return view('admin.news.edit', compact('newsItem'));
    }
    // verwerken formulier

    public function update(Request $request, NewsItem $newsItem)
    {
        // Validatie input
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'published_at' => 'required|date',
            'image' => 'nullable|image|max:2048'
        ]);
        // Opslaan afbeedling (als die werd meegegeven)
        if ($request->hasFile('image')) {
            if ($newsItem->image) {
                Storage::disk('public')->delete($newsItem->image);
            }
            $validated['image'] = $request->file('image')->store('news_images', 'public');
        }
        // Update newsitem
        $newsItem->update($validated);

        return redirect()->route('news.admin.index')->with('success', 'Nieuwsitem bijgewerkt');
    }

    // Verwijder newsitem en eventueel afbeelding
    public function destroy(NewsItem $newsItem)
    {
        if ($newsItem->image) {
            Storage::disk('public')->delete($newsItem->image);
        }
        $newsItem->delete();

        return redirect()->route('news.admin.index')->with('success', 'Nieuwsitem verwijderd');
    }
}
