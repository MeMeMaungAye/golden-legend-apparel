<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'slug'   => ['nullable', 'string', 'max:255'],
            'logo'   => ['nullable', 'image', 'max:2048'],
            'status' => ['nullable', 'string', 'max:50'],
        ]);

        $slug = !empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['name']);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('brands', 'public');
        }

        Brand::create([
            'name'   => $validated['name'],
            'slug'   => $slug,
            'logo'   => $logoPath,
            'status' => $validated['status'] ?? 'active',
        ]);

        return back()->with('success', 'Brand ကို Database ထဲ သိမ်းဆည်းပြီးပါပြီ။');
    }
}