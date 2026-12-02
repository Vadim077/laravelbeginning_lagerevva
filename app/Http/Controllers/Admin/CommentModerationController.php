<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CommentModerationController extends Controller
{
    public function index(): View
    {
        $pendingComments = Comment::where('is_approved', false)
            ->with(['commentable', 'user'])
            ->latest()
            ->get();

        $approvedComments = Comment::where('is_approved', true)
            ->with(['commentable', 'user'])
            ->latest()
            ->take(15)
            ->get();

        return view('admin.comments.index', compact('pendingComments', 'approvedComments'));
    }

    public function approve(int $id): RedirectResponse
    {
        $comment = Comment::findOrFail($id);
        $comment->update(['is_approved' => true]);

        return back()->with('success', "Комментарий #{$id} успешно одобрен");
    }

    public function destroy(int $id): RedirectResponse
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        return back()->with('success', "Комментарий #{$id} удален");
    }
}
