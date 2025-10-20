<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home() {
        return view('home');
    }

    public function layanan() {
        return view('layanan');
    }

    public function struktur() {
        return view('struktur');
    }

    public function kontak() {
        return view('kontak');
    }

    public function login() {
        return view('login');
    }
}