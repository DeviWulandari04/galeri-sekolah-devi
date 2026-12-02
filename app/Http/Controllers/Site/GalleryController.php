<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Photo;

class GalleryController extends Controller
{
    public function index()
    {
        $photos = Photo::with('album')
            ->withCount(['likes', 'comments'])
            ->latest()
            ->paginate(12);

        return view('pages.galeri', compact('photos'));
    }
}
