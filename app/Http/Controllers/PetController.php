<?php

namespace App\Http\Controllers;

use App\Models\Pet;

class PetController extends Controller
{
    public function index()
    {
        $data = Pet::with(['pemilik', 'ras'])->get();
        return view('pet', compact('data'));
    }
}