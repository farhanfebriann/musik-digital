<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Request $request)
    {
        $query    = Comment::with('pendengar', 'song')->latest();
        $approved = $request->get('approved');
        if ($approved !== null) {
            $query->where('is_approved', (bool) $approved);
        }
        $comments = $query->paginate(20)->withQueryString();
        return view('admin.comments.index', compact('comments'));
    }

    public function toggleApproval(int $id)
    {
        $comment = Comment::findOrFail($id);
        $comment->update(['is_approved' => !$comment->is_approved]);
        return back()->with('success', 'Status komentar diperbarui.');
    }

    public function destroy(int $id)
    {
        Comment::findOrFail($id)->delete();
        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}
