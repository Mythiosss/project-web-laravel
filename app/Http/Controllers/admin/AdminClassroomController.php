<?php

namespace App\Http\Controllers\admin;
use App\Models\Classroom;
use Illuminate\Http\Request;

class AdminClassroomController extends Controller
{
    public function index()
    {
        $grades = Classroom::all();
        $title = 'Classroom';
        return view('admin.classroom', ['title' => $title ,'classroom' => $grades]);
    }
}
