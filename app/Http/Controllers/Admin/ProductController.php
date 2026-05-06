<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $products = $query->latest()->paginate(15)->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|string|max:100',
            'price'       => 'required|numeric|min:0',
            'old_price'   => 'nullable|numeric|min:0',
            'rating'      => 'nullable|integer|between:1,5',
            'reviews'     => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|max:2048',
            'image_url'   => 'nullable|string',
        ]);

        $imagePath = $this->resolveImage($request);

        Product::create([
            'name'        => $request->name,
            'category'    => $request->category,
            'price'       => $request->price,
            'old_price'   => $request->old_price ?: null,
            'rating'      => $request->rating ?? 5,
            'reviews'     => $request->reviews ?? 0,
            'description' => $request->description,
            'image'       => $imagePath,
            'is_new'      => $request->boolean('is_new'),
            'is_active'   => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.products.index')
                         ->with('success', "Product '{$request->name}' added successfully!");
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|string|max:100',
            'price'       => 'required|numeric|min:0',
            'old_price'   => 'nullable|numeric|min:0',
            'rating'      => 'nullable|integer|between:1,5',
            'reviews'     => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|max:2048',
            'image_url'   => 'nullable|string',
        ]);

        $imagePath = $this->resolveImage($request, $product->image);

        $product->update([
            'name'        => $request->name,
            'category'    => $request->category,
            'price'       => $request->price,
            'old_price'   => $request->old_price ?: null,
            'rating'      => $request->rating ?? $product->rating,
            'reviews'     => $request->reviews ?? $product->reviews,
            'description' => $request->description,
            'image'       => $imagePath,
            'is_new'      => $request->boolean('is_new'),
            'is_active'   => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.products.index')
                         ->with('success', "Product '{$product->name}' updated successfully!");
    }

    public function destroy(Product $product)
    {
        if ($product->image && !str_starts_with($product->image, 'http')) {
            Storage::disk('public')->delete($product->image);
        }

        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')
                         ->with('success', "Product '{$name}' deleted.");
    }

    private function resolveImage(Request $request, ?string $existing = null): ?string
    {
        if ($request->hasFile('image')) {
            if ($existing && !str_starts_with($existing, 'http')) {
                Storage::disk('public')->delete($existing);
            }
            return asset('storage/' . $request->file('image')->store('products', 'public'));
        }

        if ($request->filled('image_url')) {
            return $request->image_url;
        }

        return $existing;
    }
}
