<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    /**
     * Show the posse website homepage.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('website.index'); // website/index.blade.phpを返す
    }
}
