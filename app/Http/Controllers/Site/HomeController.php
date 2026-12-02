<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Photo;
use App\Models\SchoolLocation;

class HomeController extends Controller
{
    public function index()
    {
        $albums = Album::withCount('photos')->latest()->take(6)->get();
        $photos = Photo::with('album')
            ->withCount(['likes', 'comments'])
            ->latest()
            ->take(8)
            ->get();
        $location = SchoolLocation::current();

        return view('pages.home', compact('albums', 'photos', 'location'));
    }
}
