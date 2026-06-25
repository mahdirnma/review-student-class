<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Http\Requests\StoreClassroomRequest;
use App\Http\Requests\UpdateClassroomRequest;
use App\Models\Student;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classrooms = Classroom::where('is_active', 1)->paginate(2);
        return view('admin.classrooms.index', compact('classrooms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.classrooms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClassroomRequest $request)
    {
        $status=Classroom::create($request->validated());
        if ($status) {
            return redirect()->route('classrooms.index');
        }
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Classroom $classroom)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Classroom $classroom)
    {
        return view('admin.classrooms.update', compact('classroom'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClassroomRequest $request, Classroom $classroom)
    {
        $status=$classroom->update($request->validated());
        if ($status) {
            return redirect()->route('classrooms.index');
        }
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Classroom $classroom)
    {
        $classroom->update(['is_active' => 0]);
        return redirect()->route('classrooms.index');
    }

    public function memberCreate()
    {
        $students = Student::where('is_active', 1)->where('classroom_id',null)->get();
        $classrooms = Classroom::where('is_active', 1)->get();
        return view('admin.createMember', compact('students', 'classrooms'));
    }

    public function memberStore(Request $request)
    {
        $studentId=$request->student;
        $classId=$request->class;
        $student=Student::find($studentId);
        $status=$student->update(['classroom_id' => $classId]);
        if ($status) {
            return redirect()->route('classrooms.index');
        }
        return back();
    }
}
