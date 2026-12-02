<?php

namespace App\Http\Controllers;

use App\Events\CommentCreated;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, int $postId): RedirectResponse
    {
        $validated = $request->validate([
            'author_name' => 'nullable|string|max:100',
            'body' => 'required|string|min:3',
        ]);

        $post = Post::findOrFail($postId);
        $user = auth()->user();

        $authorName = $validated['author_name'] ?: ($user ? $user->name : 'Гость');

        $comment = $post->comments()->create([
            'user_id' => $user?->id,
            'author_name' => $authorName,
            'body' => $validated['body'],
            'is_approved' => false,
        ]);

        event(new CommentCreated($comment));

        return redirect()->route('posts.show', $post->id)
            ->with('success', 'Комментарий отправлен и ожидает проверки модератором');
    }

    public function approve(int $id): RedirectResponse
    {
        $comment = Comment::findOrFail($id);
        $comment->update(['is_approved' => true]);

        return back()->with('success', 'Комментарий одобрен');
    }

    public function destroy(int $id): RedirectResponse
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        return back()->with('success', 'Комментарий удален');
    }
}
