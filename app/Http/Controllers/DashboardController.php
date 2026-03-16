<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Subject;
use App\Models\Assignment;
use App\Models\AuditLog;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_teachers'      => Teacher::where('status', 'active')->count(),
            'total_subjects'      => Subject::count(),
            'assigned_subjects'   => Subject::where('status', 'assigned')->count(),
            'pending_assignments' => Assignment::where('status', 'pending')->count(),
            'flagged_assignments' => Assignment::where('status', 'flagged')->count(),
            'approved_assignments'=> Assignment::where('status', 'approved')->count(),
        ];

        $stats['unassigned_subjects'] = $stats['total_subjects'] - $stats['assigned_subjects'];
        $stats['assignment_rate']     = $stats['total_subjects'] > 0
            ? round(($stats['assigned_subjects'] / $stats['total_subjects']) * 100)
            : 0;

        $recentActivity = AuditLog::orderBy('created_at', 'desc')->limit(8)->get();

        $overloadedTeachers = Teacher::where('status', 'active')->get()
            ->filter(fn($t) => $t->is_overloaded);

        $systemStatus = [
            ['name' => 'Data Validation'],
            ['name' => 'AI Assignment Engine'],
            ['name' => 'Report Generator'],
            ['name' => 'Database Sync'],
        ];

        // For modals
        $teachers = Teacher::where('status', 'active')->orderBy('name')->get();

        $subjects = Subject::with(['assignment' => function($q) {
            $q->with('teacher')->whereIn('status', ['approved', 'flagged']);
        }])->orderBy('name')->get();

        return view('dashboard', compact(
            'stats', 'recentActivity', 'overloadedTeachers',
            'systemStatus', 'teachers', 'subjects'
        ));
    }
}