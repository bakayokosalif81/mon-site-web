<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Affiche la liste des produits (admin).
     */
    public function index()
    {
        $products = Product::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    /**
     * Affiche le formulaire de création d'un produit.
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     * Enregistre un nouveau produit.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'version' => ['nullable', 'string', 'max:50'],
            'description' => ['required', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'download_link' => ['nullable', 'url', 'max:255'],
            'demo_link' => ['nullable', 'url', 'max:255'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'is_published' => ['boolean'],
        ]);

        $validated['user_id'] = auth()->id();
        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published', false);

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('status', 'Publication créée avec succès.');
    }

    /**
     * Affiche le formulaire d'édition d'un produit.
     */
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Met à jour un produit.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'version' => ['nullable', 'string', 'max:50'],
            'description' => ['required', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'download_link' => ['nullable', 'url', 'max:255'],
            'demo_link' => ['nullable', 'url', 'max:255'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'is_published' => ['boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published', false);

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('status', 'Publication mise à jour avec succès.');
    }

    /**
     * Supprime un produit.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('status', 'Publication supprimée.');
    }
}
