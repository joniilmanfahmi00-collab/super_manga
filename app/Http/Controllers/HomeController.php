<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Narik 15 manga panganyarna, nganggo pagination
        $mangas = Manga::orderBy('created_at', 'desc')->paginate(15);

        return view('home', compact('mangas'));
    }
}