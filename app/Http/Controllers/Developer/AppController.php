<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppController extends Controller
{
    /**
     * Geliştiricinin yalnızca kendi uygulamaları (salt okunur).
     */
    public function index(Request $request): View
    {
        $apps = $request->user()->apps()->latest()->get();

        return view('developer.apps', ['apps' => $apps]);
    }
}
