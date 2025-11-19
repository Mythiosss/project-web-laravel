<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // app/Http/Controllers/Admin/DashboardController.php
    public function index()
    {
        return view('admin.dashboard', [
            'title'          => 'Dashboard',
            'studentCount'   => \App\Models\Student::count(),
            'teacherCount'   => \App\Models\Teacher::count(),
            'subjectCount'   => \App\Models\Subject::count(),
            'classCount'     => \App\Models\SchoolClass::count(), // kalau ada
            'recentSubjects' => \App\Models\Subject::latest()->take(5)->get(),
            'recentTeachers' => \App\Models\Teacher::with('subject')->latest()->take(5)->get(),
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    
}
