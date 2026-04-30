<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\Project;
use App\Models\Alert;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('home', [
            'studentsCount'    => Student::count(),
            'supervisorsCount' => Supervisor::count(),
            'completedProjects'=> Project::where('progress', 100)->count(),
            'alertsCount'      => Alert::count(),
            'alerts'           => Alert::with('student')->latest()->take(10)->get(),
        ]);
    }
}
