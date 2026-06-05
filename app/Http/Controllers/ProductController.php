<?php

namespace App\Http\Controllers;

use App\Models\Product;
use GuzzleHttp\Psr7\Query;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search');

        $products = Product::query()->when($search, fn($query) => $query->where(
            'name',
            'like',
            "%{$search}%"
        ))->latest()->get();

        return Inertia::render('products/Index', [
            'allProduct' => $products,
            'filters' => [
                'search' => $search,
            ]
        ]);
    }
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric'],
            'description' => ['nullable', 'string'],
        ]);

        Product::create($validate);

        return redirect()->route('products.index');
    }

}
