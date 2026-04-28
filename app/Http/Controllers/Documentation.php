<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Documentation extends Controller
{
    public function index()
    {
        return view('documentation.index');
    }
}
