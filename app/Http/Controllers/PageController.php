<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function petunjuk()
    {
        return view('pages.petunjuk');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function gejalaSolusi()
    {
        return view('pages.gejala-solusi');
    }
}
