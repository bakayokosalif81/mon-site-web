<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    /**
     * Page d'accueil publique : affiche les produits/logiciels publiés.
     */
    public function home()
    {
        $products = Product::published()
            ->latest()
            ->paginate(9);

        return view('welcome', compact('products'));
    }

    /**
     * Affiche le détail d'un produit publié.
     */
    public function product(Product $product)
    {
        if (!$product->is_published) {
            abort(404);
        }

        return view('site.product', compact('product'));
    }
}
