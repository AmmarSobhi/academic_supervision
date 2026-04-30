<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Student;
use App\Models\Supervisor;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function __construct()
    { 
        $this->middleware('auth');
    }

    public function index()
    {
        return view('students.index', [
            'students'    => Student::with('supervisor')->get(),
            'supervisors' => Supervisor::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'university_id' => 'required|string|unique:students,university_id',
            'major'         => 'required|string',
            'academic_plan' => 'required|in:بكالوريوس,ماجستير,دكتوراه',
            'status'        => 'required|in:نشط,تحت الإشراف,متوقف',
            'supervisor_id' => 'nullable|exists:supervisors,id',
        ]);

        Student::create($data);
        return redirect()->route('students.index')->with('success', 'تم إضافة الطالب بنجاح ✅');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'تم حذف الطالب');
    }
}
