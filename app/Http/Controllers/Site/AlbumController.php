<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('q', ''));
        $sort = (string) $request->input('sort', 'newest');

        $albums = Album::withCount('photos')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%'.$search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%');
                });
            })
            ->when($sort === 'oldest', fn ($query) => $query->oldest())
            ->when($sort === 'title', fn ($query) => $query->orderBy('title'))
            ->when($sort === 'photos', fn ($query) => $query->orderByDesc('photos_count'))
            ->when(! in_array($sort, ['oldest', 'title', 'photos'], true), fn ($query) => $query->latest())
            ->paginate(12)
            ->withQueryString();

        return view('pages.album.index', compact('albums', 'search', 'sort'));
    }

    public function show(Album $album)
    {
        $album->load(['photos' => fn ($query) => $query->orderBy('position')])
            ->loadCount('photos');

        return view('pages.album.show', compact('album'));
    }
}
