<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Show product list
    public function index()
    {
        $products = session('products', []);
        return view('products', [
            'products' => $products,
            'query' => ''
        ]);
    }

    // Add product
    public function store(Request $request)
    {
        $products = session('products', []);
        $nextId = count($products) > 0 ? max(array_column($products, 'id')) + 1 : 1;

        $products[] = [
            'id' => $nextId,
            'name' => $request->name,
            'category' => $request->category,
            'quantity' => $request->quantity,
            'price' => $request->price,
        ];

        session(['products' => $products]);

        return redirect()->route('products.index')->with('success', 'Product added!');
    }

    // Show edit form
    public function edit($id)
    {
        $products = session('products', []);
        $product = collect($products)->firstWhere('id', $id);

        if (!$product) {
            return redirect()->route('products.index')->with('error', 'Product not found');
        }

        return view('productInfoedit', ['product' => $product]);
    }

    // Update product
    public function update(Request $request, $id)
    {
        $products = session('products', []);

        foreach ($products as &$product) {
            if ($product['id'] == $id) {
                $product['name'] = $request->name;
                $product['category'] = $request->category;
                $product['quantity'] = $request->quantity;
                $product['price'] = $request->price;
                break;
            }
        }

        session(['products' => $products]);

        return redirect()->route('products.index')->with('success', 'Product updated!');
    }

    // Delete product
    public function destroy($id)
    {
        $products = session('products', []);
        $products = array_filter($products, fn($p) => $p['id'] != $id);

        session(['products' => $products]);

        return redirect()->route('products.index')->with('success', 'Product deleted!');
    }

    // Search products
    public function search(Request $request)
    {
        $products = session('products', []);
        $query = $request->query('query', '');

        $filtered = array_filter($products, fn($p) =>
            stripos($p['name'], $query) !== false
        );

        return view('products', [
            'products' => $filtered,
            'query' => $query
        ]);
    }
}
