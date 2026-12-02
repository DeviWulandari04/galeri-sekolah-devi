<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Photo;

class PhotoController extends Controller
{
    public function show(Photo $photo)
    {
        $photo->load('album')->loadCount(['likes', 'comments']);

        $comments = $photo->comments()->with('user')->latest()->get();

        $related = Photo::where('album_id', $photo->album_id)
            ->whereKeyNot($photo->id)
            ->withCount(['likes', 'comments'])
            ->orderBy('position')
            ->take(6)
            ->get();

        return view('pages.foto.show', compact('photo', 'comments', 'related'));
    }
}
