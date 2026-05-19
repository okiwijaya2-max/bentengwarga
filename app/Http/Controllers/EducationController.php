<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class EducationController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');
        $query = Article::where('is_published', true);
        
        if ($kategori && in_array($kategori, ['preventive', 'curative'])) {
            $query->where('category', $kategori);
        }
        
        $articles = $query->orderBy('published_at', 'desc')->paginate(12);
        
        return view('edukasi.index', compact('articles', 'kategori'));
    }

    public function show($slug)
    {
        $article = Article::where('slug', $slug)
                          ->where('is_published', true)
                          ->firstOrFail();
                          
        return view('edukasi.show', compact('article'));
    }
}
