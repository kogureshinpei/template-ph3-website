<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


class PosseMediaController extends Controller
{
    public function index()
    {
        $media = PosseMedia::all();

        return view('posse-media.index', compact('media'));
    }
}
