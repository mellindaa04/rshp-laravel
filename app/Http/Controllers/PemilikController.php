<?php

namespace App\Http\Controllers;

use App\Models\Pemilik;

class PemilikController extends Controller
{
    public function index()
    {
        $data = Pemilik::with('user')->get();
        return view('pemilik', compact('data'));
    }
}