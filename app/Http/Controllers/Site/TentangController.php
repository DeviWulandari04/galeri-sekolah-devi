<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Photo;
use App\Models\SchoolLocation;

class TentangController extends Controller
{
    public function index()
    {
        $stats = [
            'albums' => Album::count(),
            'photos' => Photo::count(),
            'likes' => Like::count(),
            'comments' => Comment::count(),
        ];
        $location = SchoolLocation::current();

        return view('pages.tentang', compact('stats', 'location'));
    }
}
