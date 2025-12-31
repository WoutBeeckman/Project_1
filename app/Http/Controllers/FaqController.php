<?php

namespace App\Http\Controllers;

use App\Models\FaqCategory;
use App\Models\FaqItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FaqController extends Controller
{
    /* =====================
       Publiek
    ====================== */

    public function index()
    {
        $categories = FaqCategory::with('items')->get();
        return view('faq.index', compact('categories'));
    }

    /* =====================
       Admin
    ====================== */

    public function adminIndex()
    {
        $this->authorizeAdmin();

        $categories = FaqCategory::with('items')->get();
        return view('faq.admin.index', compact('categories'));
    }

    public function create()
    {
        $this->authorizeAdmin();

        $categories = FaqCategory::all();
        return view('faq.admin.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'faq_category_id' => 'required|exists:faq_categories,id',
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
        ]);

        FaqItem::create($request->only([
            'faq_category_id',
            'question',
            'answer',
        ]));

        return redirect()->route('faq.admin.index')
            ->with('success', 'FAQ item aangemaakt');
    }

    /* =====================
       Helper
    ====================== */

    private function authorizeAdmin()
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            abort(403);
        }
    }
    public function edit(FaqItem $item)
    {
        $this->authorizeAdmin();

        $categories = FaqCategory::all();
        return view('faq.admin.edit', compact('item', 'categories'));
    }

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

    public function destroy(FaqItem $item)
    {
        $this->authorizeAdmin();

        $item->delete();

        return redirect()->route('faq.admin.index')
            ->with('success', 'FAQ item verwijderd');
    }

    public function adminIndexCategories()
    {
        $this->authorizeAdmin();
        $categories = FaqCategory::all();
        return view('faq.admin.index_category', compact('categories'));
    }

    public function createCategory()
    {
        $this->authorizeAdmin();

        $categories = FaqCategory::all(); // haal alle categorieën op
        return view('faq.admin.create_category', compact('categories')); // meegeven aan de view
    }

    public function storeCategory(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        FaqCategory::create(['name' => $request->name]);

        return redirect()->route('faq.admin.create_category')->with('success', 'Categorie toegevoegd');
    }


    public function editCategory(FaqCategory $category)
    {
        $this->authorizeAdmin();
        return view('faq.admin.edit_category', compact('category'));
    }

    public function updateCategory(Request $request, FaqCategory $category)
    {
        $this->authorizeAdmin();
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $category->update($request->all());

        return redirect()->route('faq.admin.index_category')->with('success', 'Categorie bijgewerkt');
    }

    public function destroyCategory(FaqCategory $category)
    {
        $this->authorizeAdmin();
        $category->delete();

        return redirect()->route('faq.admin.index_category')->with('success', 'Categorie verwijderd');
    }



}
