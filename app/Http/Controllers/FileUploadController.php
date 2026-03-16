<?php

namespace App\Http\Controllers;

use App\Services\CsvParserService;
use Illuminate\Http\Request;
use App\Models\AuditLog;
use App\Models\Teacher;
use App\Models\Subject;

class FileUploadController extends Controller
{
    public function __construct(private CsvParserService $parser) {}

    public function index(Request $request)
    {
        if ($request->has('sample')) {
            $type = $request->sample;
            $path = storage_path("app/samples/{$type}_sample.csv");
            if (in_array($type, ['teachers', 'subjects']) && file_exists($path)) {
                return response()->download($path, "{$type}_sample.csv", ['Content-Type' => 'text/csv']);
            }
        }

        $uploadedFiles = AuditLog::where('module', 'upload')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $teacherCount = Teacher::count();
        $subjectCount = Subject::count();

        return view('upload', compact('uploadedFiles', 'teacherCount', 'subjectCount'));
    }

    public function uploadTeachers(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx,xls|max:10240',
        ]);

        $file = $request->file('file');
        $result = $this->parser->parseTeachers($file);

        $status = empty($result['errors']) ? 'success' : 'warning';
        $message = "Imported {$result['imported']} teachers.";
        if (!empty($result['errors'])) {
            $message .= ' ' . count($result['errors']) . ' error(s) found.';
        }
        if (!empty($result['warnings'])) {
            $message .= ' ' . count($result['warnings']) . ' warning(s).';
        }

        return back()->with([
            'status' => $status,
            'message' => $message,
            'errors' => $result['errors'],
            'warnings' => $result['warnings'],
            'imported' => $result['imported'],
        ]);
    }

    public function uploadSubjects(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx,xls|max:10240',
        ]);

        $file = $request->file('file');
        $result = $this->parser->parseSubjects($file);

        $status = empty($result['errors']) ? 'success' : 'warning';
        $message = "Imported {$result['imported']} subjects.";
        if (!empty($result['errors'])) {
            $message .= ' ' . count($result['errors']) . ' error(s) found.';
        }

        return back()->with([
            'status' => $status,
            'message' => $message,
            'errors' => $result['errors'],
            'warnings' => $result['warnings'],
            'imported' => $result['imported'],
        ]);
    }

    public function clearTeachers()
    {
        Teacher::truncate();
        AuditLog::record('Teachers Cleared', 'upload', 'All teacher records have been cleared', 'warning');
        return back()->with(['status' => 'success', 'message' => 'All teacher records cleared.']);
    }

    public function clearSubjects()
    {
        Subject::truncate();
        AuditLog::record('Subjects Cleared', 'upload', 'All subject records have been cleared', 'warning');
        return back()->with(['status' => 'success', 'message' => 'All subject records cleared.']);
    }
}
