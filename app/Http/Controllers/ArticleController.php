<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

/**
 * Quản lý hiển thị danh sách và chi tiết bài viết, tin tức showroom.
 */
class ArticleController extends Controller
{
    /**
     * Hiển thị danh sách bài viết đã xuất bản kèm bộ lọc theo danh mục.
     */
    public function index(Request $request)
    {
        // Lọc bài viết đã xuất bản và áp dụng bộ lọc danh mục nếu có
        $category = $request->input('category');
        $query = Article::where('is_published', true)->latest('published_at');

        if ($category) {
            $query->where('category', $category);
        }

        $articles = $query->paginate(9)->withQueryString();
        $recentArticles = Article::where('is_published', true)->latest('published_at')->take(4)->get();

        return view('articles.index', compact('articles', 'recentArticles', 'category'));
    }

    /**
     * Hiển thị chi tiết bài viết theo slug và tăng lượt xem.
     */
    public function show($slug)
    {
        $article = Article::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $article->increment('view_count');

        // Lấy tối đa 3 bài viết liên quan cùng danh mục
        $relatedArticles = Article::where('id', '!=', $article->id)
            ->where('is_published', true)
            ->where('category', $article->category)
            ->latest()
            ->take(3)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles'));
    }
}
