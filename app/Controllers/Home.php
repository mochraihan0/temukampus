<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('home', [
            'title' => 'Beranda'
        ]);
    }

    public function login()
    {
        return view('login', [
            'title' => 'Masuk'
        ]);
    }

    public function register()
    {
        return view('register', [
            'title' => 'Daftar'
        ]);
    }
}
