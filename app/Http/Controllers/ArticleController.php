<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Frontend Public Methods
    |--------------------------------------------------------------------------
    */

    public function frontendIndex()
    {
        $articles = Article::where('status', 'published')->latest()->paginate(6);
        $featuredArticles = Article::where('status', 'published')->where('is_featured', true)->latest()->take(3)->get();
        
        return view('frontend.articles.index', compact('articles', 'featuredArticles'));
    }

    public function show(string $slug)
    {
        $article = Article::where('slug', $slug)->where('status', 'published')->firstOrFail();
        
        // Tambahkan jumlah view setiap kali artikel dibaca
        $article->increment('views');

        return view('frontend.articles.show', compact('article'));
    }

    /*
    |--------------------------------------------------------------------------
    | Backend Admin CRUD (Resource Methods)
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $articles = Article::latest()->paginate(10);
        return view('backend.article.index', compact('articles'));
    }

    public function create()
    {
        return view('backend.article.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'slug'        => 'nullable|string|max:255|unique:articles,slug',
            'category'    => 'nullable|string|max:100',
            'excerpt'     => 'nullable|string|max:200',
            'content'     => 'required|string',
            'status'      => 'required|in:draft,published',
            'is_featured' => 'nullable|boolean',
            'tags'        => 'nullable|string|max:255',
            'thumbnail'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $slug = $request->filled('slug') 
            ? Str::slug($request->slug) 
            : Str::slug($request->title) . '-' . Str::random(5);

        $data = [
            'title'       => $request->title,
            'slug'        => $slug,
            'category'    => $request->category,
            'excerpt'     => $request->excerpt,
            'content'     => $request->content,
            'status'      => $request->status,
            'is_featured' => $request->has('is_featured'),
            'tags'        => $request->tags,
        ];

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('articles', 'public');
        }

        Article::create($data);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dibuat!');
    }

    public function edit(Article $article)
    {
        return view('backend.article.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'slug'        => 'nullable|string|max:255|unique:articles,slug,' . $article->id,
            'category'    => 'nullable|string|max:100',
            'excerpt'     => 'nullable|string|max:200',
            'content'     => 'required|string',
            'status'      => 'required|in:draft,published',
            'is_featured' => 'nullable|boolean',
            'tags'        => 'nullable|string|max:255',
            'thumbnail'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = [
            'title'       => $request->title,
            'category'    => $request->category,
            'excerpt'     => $request->excerpt,
            'content'     => $request->content,
            'status'      => $request->status,
            'is_featured' => $request->has('is_featured'),
            'tags'        => $request->tags,
        ];

        if ($request->filled('slug')) {
            $data['slug'] = Str::slug($request->slug);
        } elseif ($article->title !== $request->title) {
            $data['slug'] = Str::slug($request->title) . '-' . Str::random(5);
        }

        if ($request->hasFile('thumbnail')) {
            if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
                Storage::disk('public')->delete($article->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('articles', 'public');
        }

        $article->update($data);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui!');
    }

    public function destroy(Article $article)
    {
        if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus!');
    }
}