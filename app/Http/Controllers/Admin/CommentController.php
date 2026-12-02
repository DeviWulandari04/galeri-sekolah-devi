<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Photo;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Request $request)
    {
        $comments = Comment::with(['photo', 'user'])
            ->when($request->input('photo_id'), fn ($query, $id) => $query->where('photo_id', $id))
            ->when($request->input('q'), fn ($query, $q) => $query->where('isi', 'like', '%'.$q.'%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $photos = Photo::orderBy('title')->get(['id', 'title']);

        return view('admin.comments.index', compact('comments', 'photos'));
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}
