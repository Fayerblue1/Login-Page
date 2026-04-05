<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Http\Requests\StoreStudentRequest;

class TugasController extends Controller
{
    public function index()
    {
    //cara baru
    
    $students = Student::with('tasks')->get();
    return view('profile',compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }


    public function store(StoreStudentRequest $request)
    {
        Student::create($request->validated());
        return redirect('profiles');
    }
}