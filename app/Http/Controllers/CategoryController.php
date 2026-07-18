<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = \App\Models\Category::latest()->get();
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
        'name' => 'required',
        'slug' => 'required|unique:categories',
        'description' => 'nullable',
    ]);

    \App\Models\Category::create([
        'user_id' => 1,
        'name' => $request->name,
        'slug' => $request->slug,
        'description' => $request->description,
    ]);

    return redirect()->route('categories.index')
                     ->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $category = \App\Models\Category::findOrFail($id);
         return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:categories,slug,' . $id,
            'description' => 'nullable',
       ]);

       $category = \App\Models\Category::findOrFail($id);

    $category->update([
        'name' => $request->name,
        'slug' => $request->slug,
        'description' => $request->description,
    ]);

    return redirect()->route('categories.index')
        ->with('success', 'Kategori berhasil diupdate');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = \App\Models\Category::findOrFail($id);

    $category->delete();

    return redirect()->route('categories.index')
        ->with('success', 'Kategori berhasil dihapus');
    }
}
