<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Project;
use App\Models\Student;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        return view('projects.index', [
            'projects' => Project::with('student')->get(),
            'students' => Student::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'student_id'   => 'required|exists:students,id',
            'progress'     => 'required|integer|min:0|max:100',
            'last_updated' => 'required|date',
        ]);

        Project::create($data);
        return redirect()->route('projects.index')->with('success', 'تم إضافة المشروع بنجاح ✅');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'تم حذف المشروع');
    }
}