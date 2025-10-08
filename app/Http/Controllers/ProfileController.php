<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        return view ('profil', [
        'title' => "Profil",
        'nama' => 'Sharlyf Rajashsatara Altafarrel',
        'kelas'   => 'XI PPLG',
        'sekolah' => 'SMK RUS',
    ]);
    }
}
