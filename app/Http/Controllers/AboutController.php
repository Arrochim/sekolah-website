<?php

namespace App\Http\Controllers;

class AboutController extends Controller
{
    public function index()
    {
        return view('pages.about.profil');
    }

    public function profil()
    {
        return view('pages.about.profil');
    }

    public function pimpinan()
    {
        return view('pages.about.pimpinan');
    }

    public function struktur()
    {
        return view('pages.about.struktur');
    }

    public function guru()
    {
        return view('pages.about.guru');
    }

    public function unit()
    {
        return view('pages.about.unit');
    }

    public function kontak()
    {
        return view('pages.about.kontak');
    }
}
