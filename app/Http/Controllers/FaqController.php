<?php

namespace App\Http\Controllers;

use App\Models\FaqCategory;
use App\Models\FaqItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Controller voor de FAQ
class FaqController extends Controller
{
    // Publieke FAQ

    public function index()
    {
        // Eager loading, vermijden van N+1 querries
        $categories = FaqCategory::with('items')->get();
        return view('faq.index', compact('categories'));
    }

    // Admin gedeelte

    public function adminIndex()
    {
        $this->authorizeAdmin();

        // Categorie kiezen
        $categories = FaqCategory::with('items')->get();
        return view('faq.admin.index', compact('categories'));
    }

    // Formulier tonen

    public function create()
    {
        $this->authorizeAdmin();

        $categories = FaqCategory::all();
        return view('faq.admin.create', compact('categories'));
    }
    // Verwerken formulier en FAQ item aanmaken
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        // Validatie
        $request->validate([
            'faq_category_id' => 'required|exists:faq_categories,id',
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
        ]);

        // Aanmaken nieuwe FAQ item

        FaqItem::create($request->only([
            'faq_category_id',
            'question',
            'answer',
        ]));

        return redirect()->route('faq.admin.index')
            ->with('success', 'FAQ item aangemaakt');
    }

    // Check of gebruiker admin is

    private function authorizeAdmin()
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            abort(403);
        }
    }

    // Formulier voor het updaten van een FAQ item
    public function edit(FaqItem $item)
    {
        $this->authorizeAdmin();

        $categories = FaqCategory::all();
        return view('faq.admin.edit', compact('item', 'categories'));
    }
    // Verwerken van FAQ item formu
    public function update(Request $request, FaqItem $item)
    {
        $this->authorizeAdmin();

        $request->validate([
            'faq_category_id' => 'required|exists:faq_categories,id',
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
        ]);

        $item->update($request->only([
            'faq_category_id',
            'question',
            'answer',
        ]));

        return redirect()->route('faq.admin.index')
            ->with('success', 'FAQ item bijgewerkt');
    }

    // Verwijderen FAQ item
    public function destroy(FaqItem $item)
    {
        $this->authorizeAdmin();

        $item->delete();

        return redirect()->route('faq.admin.index')
            ->with('success', 'FAQ item verwijderd');
    }

    // Overzicht categorieën
    public function adminIndexCategories()
    {
        $this->authorizeAdmin();
        $categories = FaqCategory::all();
        return view('faq.admin.index_category', compact('categories'));
    }

    // Formulier voor aanmaken formulier

    public function createCategory()
    {
        $this->authorizeAdmin();

        $categories = FaqCategory::all(); // haal alle categorieën op
        return view('faq.admin.create_category', compact('categories')); // meegeven aan de view
    }

    // Verwerk formulier

    public function storeCategory(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        FaqCategory::create(['name' => $request->name]);

        return redirect()->route('faq.admin.create_category')->with('success', 'Categorie toegevoegd');
    }

    // Formulier aanpassen categorie
    public function editCategory(FaqCategory $category)
    {
        $this->authorizeAdmin();
        return view('faq.admin.edit_category', compact('category'));
    }

    // Verwerk formulier
    public function updateCategory(Request $request, FaqCategory $category)
    {
        $this->authorizeAdmin();
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $category->update($request->all());

        return redirect()->route('faq.admin.index_category')->with('success', 'Categorie bijgewerkt');
    }

    // Verwijder FAQ categorie
    public function destroyCategory(FaqCategory $category)
    {
        $this->authorizeAdmin();
        $category->delete();

        return redirect()->route('faq.admin.index_category')->with('success', 'Categorie verwijderd');
    }



}
