<?php

namespace App\Http\Controllers;
use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function index()
    {
        $grades = Classroom::all();
        $title = 'Classroom';
        return view('classroom', ['title' => $title ,'classroom' => $grades]);
    }
}
