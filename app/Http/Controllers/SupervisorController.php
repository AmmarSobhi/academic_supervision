<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Supervisor;
use App\Models\Student;
use Illuminate\Http\Request;

class SupervisorController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        return view('supervisors.index', [
            'supervisors' => Supervisor::all(),
            'students'    => Student::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'department'     => 'required|string|max:255',
            'students_count' => 'nullable|integer|min:0',
        ]);

        Supervisor::create($data);
        return redirect()->route('supervisors.index')->with('success', 'تم إضافة المشرف بنجاح ✅');
    }

    public function assign(Request $request)
    {
        $data = $request->validate([
            'student_id'    => 'required|exists:students,id',
            'supervisor_id' => 'required|exists:supervisors,id',
        ]);

        $student = Student::findOrFail($data['student_id']);
        $student->update([
            'supervisor_id' => $data['supervisor_id'],
            'status'        => 'تحت الإشراف',
        ]);

        return redirect()->route('supervisors.index')->with('success', 'تم تعيين المشرف بنجاح ✅');
    }

    public function destroy(Supervisor $supervisor)
    {
        $supervisor->delete();
        return redirect()->route('supervisors.index')->with('success', 'تم حذف المشرف');
    }
}
