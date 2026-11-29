<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('frontend.home', compact('products'));
    }

    // public function homeV1()
    // {
    //     $products = Product::all();
    //     return view('frontend.home-variant-1', compact('products'));
    // }

    // public function homeV2()
    // {
    //     $products = Product::all();
    //     return view('frontend.home-variant-2', compact('products'));
    // }

    // public function homeV3()
    // {
    //     $products = Product::all();
    //     return view('frontend.home-variant-3', compact('products'));
    // }

    public function shop()
    {
        $products = Product::all();
        return view('frontend.shop', compact('products'));
    }

    public function features()
    {
        return view('frontend.features');
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $brands     = Brand::orderBy('name')->get();
        $products   = Product::with(['category', 'brand'])->latest()->get();

        return view('admin.products.create', compact('categories', 'brands', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'sku'           => ['required', 'string', 'max:100', 'unique:products,sku'],
            'description'   => ['nullable', 'string'],
            'regular_price' => ['required', 'numeric', 'min:0'],
            'sale_price'    => ['nullable', 'numeric', 'min:0'],
            'category_id'   => ['nullable', 'integer', 'exists:categories,id'],
            'brand_id'      => ['nullable', 'integer', 'exists:brands,id'],
            'size'          => ['nullable', 'string', 'max:50'],
            'color'         => ['nullable', 'string', 'max:50'],
            'stock'         => ['nullable', 'integer', 'min:0'],
            'images.*'      => ['nullable', 'image', 'max:2048'],
        ]);

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $imagePaths[] = $file->store('products', 'public');
            }
        }

        $product = Product::create([
            'name'          => $validated['name'],
            'sku'           => $validated['sku'],
            'description'   => $validated['description'] ?? null,
            'regular_price' => $validated['regular_price'],
            'sale_price'    => $validated['sale_price'] ?? null,
            'category_id'   => $validated['category_id'] ?? null,
            'brand_id'      => $validated['brand_id'] ?? null,
            'images'        => $imagePaths,
        ]);

        if (!empty($validated['size']) || !empty($validated['color']) || isset($validated['stock'])) {
            ProductVariant::create([
                'product_id'  => $product->id,
                'product_sku' => $validated['sku'],
                'size'        => $validated['size'] ?? null,
                'color'       => $validated['color'] ?? null,
                'stock'       => $validated['stock'] ?? 0,
            ]);
        }

        return back()->with('success', 'Product ကို Database ထဲ သိမ်းဆည်းပြီးပါပြီ။');
    }
}