<?php

namespace App\Controllers;

class AuthPages extends BaseController
{
    public function login()
    {
        return view('login', [
            'title' => 'Masuk'
        ]);
    }
}
