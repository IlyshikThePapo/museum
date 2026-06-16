<?php

namespace App\Http\Controllers;

use App\Models\Battle;

class MapController extends Controller
{
    public function index()
    {
        $battles = Battle::whereNotNull('lat')->whereNotNull('lng')->get();
        return view('map', compact('battles'));
    }
}