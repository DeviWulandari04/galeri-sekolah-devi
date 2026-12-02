<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\SchoolLocation;

class PetaController extends Controller
{
    public function index()
    {
        $location = SchoolLocation::current();

        return view('pages.peta', compact('location'));
    }
}
