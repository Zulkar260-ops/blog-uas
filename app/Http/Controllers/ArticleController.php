<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Article;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          $articles = \App\Models\Article::where('user_id', Auth::id())
                    ->latest()
                    ->get();

          return view('articles.index', compact('articles'));
    }

    public function home()
{
    $query = Article::with(['category', 'user'])
        ->where('status', 'published');

    if (request('search')) {
        $query->where('title', 'like', '%' . request('search') . '%');
    }

    if (request('category')) {
        $query->where('category_id', request('category'));
    }

    $articles = $query->latest()->get();

    $categories = \App\Models\Category::all();

    return view('welcome', compact('articles', 'categories'));
    
}

public function showPublic(Article $article)
{
    return view('articles.show', compact('article'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = \App\Models\Category::all();

    return view('articles.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'title' => 'required',
        'category_id' => 'required',
        'content' => 'required',
        'status' => 'required',
        'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $thumbnail = null;

    if ($request->hasFile('thumbnail')) {
        $thumbnail = $request->file('thumbnail')->store('thumbnails', 'public');
    }

    $slug = \Illuminate\Support\Str::slug($request->title);

$originalSlug = $slug;

$count = 1;

while (\App\Models\Article::where('slug', $slug)->exists()) {

    $slug = $originalSlug . '-' . $count;

    $count++;

}

    \App\Models\Article::create([
        'title' => $request->title,
        'slug' => $slug,
        'content' => $request->content,
        'category_id' => $request->category_id,
        'status' => $request->status,
        'thumbnail' => $thumbnail,
        'user_id' => Auth::id(),
    ]);

    return redirect()->route('articles.index')
                     ->with('success', 'Artikel berhasil ditambahkan.');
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
        $article = \App\Models\Article::where('user_id', Auth::id())
            ->findOrFail($id);

    $categories = \App\Models\Category::all();

    return view('articles.edit', compact('article', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $article = \App\Models\Article::where('user_id', Auth::id())
            ->findOrFail($id);

    $request->validate([
        'title' => 'required',
        'category_id' => 'required',
        'content' => 'required',
        'status' => 'required',
        'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('thumbnail')) {

        $thumbnail = $request->file('thumbnail')->store('thumbnails', 'public');

        $article->thumbnail = $thumbnail;
    }

    $article->title = $request->title;
    $article->slug = \Illuminate\Support\Str::slug($request->title);
    $article->category_id = $request->category_id;
    $article->content = $request->content;
    $article->status = $request->status;

    $article->save();

    return redirect()->route('articles.index')
                     ->with('success', 'Artikel berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $article = \App\Models\Article::where('user_id', Auth::id())
            ->findOrFail($id);

    $article->delete();

    return redirect()->route('articles.index')
                     ->with('success', 'Artikel berhasil dihapus.');
    }
}
