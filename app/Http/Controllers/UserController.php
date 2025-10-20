<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $data = User::with('role')->get();
        return view('users', compact('data'));
    }
}