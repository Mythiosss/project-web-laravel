<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index() {
        return view('beranda');
    }

    public function profil(){
        return view('profil');
    }

    public function kontak(){
   	    return view('kontak');
    }

    public function home() {
        return view('home');
    }

    public function student() {
        return view('student');
    }

}
