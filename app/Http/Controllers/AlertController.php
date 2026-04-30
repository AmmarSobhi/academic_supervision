<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Alert;
use App\Models\Student;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        return view('alerts.index', [
            'alerts'   => Alert::with('student')->latest()->get(),
            'students' => Student::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id'  => 'required|exists:students,id',
            'type'        => 'required|in:danger,warning,info',
            'message'     => 'required|string',
            'alert_date'  => 'required|date',
        ]);

        Alert::create($data);
        return redirect()->route('alerts.index')->with('success', 'تم إضافة التنبيه بنجاح ✅');
    }

    public function destroy(Alert $alert)
    {
        $alert->delete();
        return redirect()->route('alerts.index')->with('success', 'تم حذف التنبيه');
    }
}