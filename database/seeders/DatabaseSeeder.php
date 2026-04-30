<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Supervisor;
use App\Models\Student;
use App\Models\Project;
use App\Models\Alert;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::create([
            'name'          => 'مدير النظام',
            'university_id' => 'admin',
            'email'         => 'admin@university.edu',
            'major'         => 'إدارة النظام',
            'password'      => Hash::make('password'),
        ]);

        // Supervisors
        $sup1 = Supervisor::create(['name' => 'د. محمد السالم',      'department' => 'علوم الحاسب',      'students_count' => 12]);
        $sup2 = Supervisor::create(['name' => 'د. سارة أحمد',        'department' => 'هندسة البرمجيات',  'students_count' => 8]);
        $sup3 = Supervisor::create(['name' => 'د. عبدالعزيز الخالدي','department' => 'نظم المعلومات',    'students_count' => 10]);

        // Students
        $s1 = Student::create(['name' => 'أحمد محمد العلي', 'university_id' => '2021001234', 'major' => 'علوم الحاسب',      'academic_plan' => 'بكالوريوس', 'status' => 'نشط',          'supervisor_id' => $sup1->id]);
        $s2 = Student::create(['name' => 'فاطمة عبدالله',   'university_id' => '2021005678', 'major' => 'هندسة البرمجيات', 'academic_plan' => 'بكالوريوس', 'status' => 'تحت الإشراف', 'supervisor_id' => $sup2->id]);
        $s3 = Student::create(['name' => 'خالد إبراهيم',    'university_id' => '2020009876', 'major' => 'نظم المعلومات',   'academic_plan' => 'بكالوريوس', 'status' => 'تحت الإشراف', 'supervisor_id' => $sup1->id]);

        // Projects
        Project::create(['name' => 'نظام إدارة المكتبات الذكي',  'student_id' => $s1->id, 'progress' => 75, 'last_updated' => '2026-03-25']);
        Project::create(['name' => 'تطبيق التعلم الإلكتروني',    'student_id' => $s2->id, 'progress' => 60, 'last_updated' => '2026-03-28']);
        Project::create(['name' => 'منصة التواصل الاجتماعي',      'student_id' => $s3->id, 'progress' => 45, 'last_updated' => '2026-03-20']);

        // Alerts
        Alert::create(['student_id' => $s1->id, 'type' => 'danger',  'message' => 'موعد تسليم المرحلة الثانية قريب - يوم الخميس 03-04-2026', 'alert_date' => '2026-03-30']);
        Alert::create(['student_id' => $s3->id, 'type' => 'warning', 'message' => 'لم يتم تحديث التقرير منذ أسبوعين - يرجى المتابعة',         'alert_date' => '2026-03-28']);
        Alert::create(['student_id' => $s2->id, 'type' => 'info',    'message' => 'تم الموافقة على خطة المشروع والانتقال للمرحلة التنفيذية',   'alert_date' => '2026-03-27']);
    }
}
