<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FileUploadController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// File Upload
Route::get('/upload', [FileUploadController::class, 'index'])->name('upload');
Route::post('/upload/teachers', [FileUploadController::class, 'uploadTeachers'])->name('upload.teachers');
Route::post('/upload/subjects', [FileUploadController::class, 'uploadSubjects'])->name('upload.subjects');
Route::delete('/upload/teachers/clear', [FileUploadController::class, 'clearTeachers'])->name('upload.teachers.clear');
Route::delete('/upload/subjects/clear', [FileUploadController::class, 'clearSubjects'])->name('upload.subjects.clear');

// Data Validation
Route::get('/validation', [AssignmentController::class, 'validation'])->name('validation');

// Assignments
Route::get('/assignment', [AssignmentController::class, 'index'])->name('assignment');
Route::post('/assignment/generate', [AssignmentController::class, 'generateAI'])->name('assignment.generate');
Route::post('/assignment/{assignment}/approve', [AssignmentController::class, 'approve'])->name('assignment.approve');
Route::post('/assignment/{assignment}/reject', [AssignmentController::class, 'reject'])->name('assignment.reject');
Route::post('/assignment/override', [AssignmentController::class, 'manualOverride'])->name('assignment.override');
Route::delete('/assignment/clear', [AssignmentController::class, 'clearAll'])->name('assignment.clear');

// Reports — all & single professor
Route::get('/reports', [ReportController::class, 'index'])->name('reports');
Route::get('/reports/view', [ReportController::class, 'viewReport'])->name('reports.view');
Route::get('/reports/export/csv', [ReportController::class, 'exportCsv'])->name('reports.export.csv');
Route::get('/reports/export/html', [ReportController::class, 'exportHtml'])->name('reports.export.html');
Route::get('/reports/export/single/{teacher}/csv', [ReportController::class, 'exportSingleCsv'])->name('reports.export.single.csv');
Route::get('/reports/export/single/{teacher}/html', [ReportController::class, 'exportSingleHtml'])->name('reports.export.single.html');

// Settings
Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

// API: used slots per teacher (for override conflict check)
Route::get('/api/teacher-used-slots/{teacher}', function(\App\Models\Teacher $teacher) {
    $used = \App\Models\Assignment::where('teacher_id', $teacher->id)
        ->whereNotNull('assigned_day')
        ->whereNotNull('assigned_time')
        ->whereIn('status', ['approved', 'flagged', 'pending'])
        ->with('subject')
        ->get()
        ->mapWithKeys(fn($a) => [
            strtolower($a->assigned_day) . '_' . $a->assigned_time => $a->subject->name ?? 'Unknown'
        ]);
    return response()->json($used);
});