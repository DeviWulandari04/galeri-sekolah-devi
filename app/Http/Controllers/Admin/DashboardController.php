<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Comment;
use App\Models\SchoolLocation;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'recentAlbums' => Album::withCount('photos')->latest()->take(5)->get(),
            'recentComments' => Comment::with('photo')->latest()->take(5)->get(),
            'location' => SchoolLocation::current(),
        ]);
    }
}
