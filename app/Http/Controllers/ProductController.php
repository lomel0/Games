<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $products = Product::with('category')
            ->orderBy('date_added', 'desc');

        if ($request->category_id) {
            $products->where(
                'category_id',
                $request->category_id
            );
        }

        $products = $products->get();

        return view(
            'products.index',
            compact(
                'products',
                'categories'
            )
        );
    }

    public function create()
    {
        $categories = Category::all();

        return view(
            'products.create',
            compact('categories')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|min:2|max:100',
            'description' => 'required|min:10',
            'price' => 'required|numeric|min:0',
            'date_added' => 'required|date',
            'category_id' => 'required|exists:categories,id'
        ]);

        Product::create($validated);

        return redirect()->route('products.index');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        return view(
            'products.edit',
            compact(
                'product',
                'categories'
            )
        );
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'title' => 'required|min:2|max:100',
            'description' => 'required|min:10',
            'price' => 'required|numeric|min:0',
            'date_added' => 'required|date',
            'category_id' => 'required|exists:categories,id'
        ]);

        $product->update($validated);

        return redirect()->route('products.index');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index');
    }
}
