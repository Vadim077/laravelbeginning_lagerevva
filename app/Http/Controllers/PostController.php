<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        // Обычные пользователи видят ТОЛЬКО опубликованные посты!
        $query = Post::published()->with(['category', 'tags', 'user'])->withCount('approvedComments');

        if ($request->filled('scope')) {
            if ($request->input('scope') === 'popular') {
                $query->popular(50);
            }
        }

        if ($request->filled('category_id')) {
            $query->byCategory((int) $request->input('category_id'));
        }

        $posts = $query->latest()->get();
        $categories = Category::all();

        return view('posts.index', compact('posts', 'categories'));
    }

    public function show(int $id): View
    {
        // Показываем пост с его одобренными комментариями
        $post = Post::published()->with(['category', 'tags', 'user', 'approvedComments.user'])->findOrFail($id);
        $post->increment('views_count');

        return view('posts.show', compact('post'));
    }
}
