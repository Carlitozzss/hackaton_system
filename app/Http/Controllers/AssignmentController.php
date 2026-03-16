<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Teacher;
use App\Models\Subject;
use App\Models\AuditLog;
use App\Services\AIAssignmentService;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function __construct(private AIAssignmentService $aiService) {}

    public function index(Request $request)
    {
        // Build teacher query — only teachers that have at least one active assignment
        $teacherQuery = Teacher::where('status', 'active')
            ->whereHas('activeAssignments');

        // Search by teacher name, employee ID, or any of their subject names/codes
        if ($request->filled('search')) {
            $search = $request->search;
            $teacherQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('employee_id', 'like', "%{$search}%")
                  ->orWhereHas('activeAssignments', fn ($a) =>
                      $a->whereHas('subject', fn ($s) =>
                          $s->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%")
                      )
                  );
            });
        }

        // Filter by assignment status
        if ($request->filled('status') && $request->status !== 'all') {
            if ($request->status === 'overload') {
                $teacherQuery->whereHas('activeAssignments', fn ($a) => $a->where('is_overload', true));
            } else {
                $teacherQuery->whereHas('activeAssignments', fn ($a) => $a->where('status', $request->status));
            }
        }

        // Filter by match type
        if ($request->filled('match_type') && $request->match_type !== 'all') {
            $teacherQuery->whereHas('activeAssignments', fn ($a) => $a->where('match_type', $request->match_type));
        }

        // Paginate by teacher — 4 teachers per page
        $pagedTeachers = $teacherQuery->orderBy('name')->paginate(4)->withQueryString();

        // Eager-load assignments + subjects for each paged teacher
        $pagedTeachers->each(fn ($t) => $t->load([
            'activeAssignments' => fn ($q) => $q->with('subject')->orderBy('created_at'),
        ]));

        $stats = [
            'total'    => Assignment::count(),
            'approved' => Assignment::where('status', 'approved')->count(),
            'flagged'  => Assignment::where('status', 'flagged')->count(),
            'pending'  => Assignment::where('status', 'pending')->count(),
        ];

        $teachers = Teacher::where('status', 'active')->orderBy('name')->get();
        $subjects = Subject::where('status', 'unassigned')->orderBy('name')->get();

        return view('assignment', compact('pagedTeachers', 'stats', 'teachers', 'subjects'));
    }

    /**
     * Trigger AI assignment (falls back to smart algorithm if no API credits)
     */
    public function generateAI()
    {
        $result = $this->aiService->generateAssignments();

        return back()->with([
            'status'  => $result['success'] ? 'success' : 'error',
            'message' => $result['message'],
        ]);
    }

    /**
     * Manual override — ADD a subject to a professor's load without removing existing ones.
     */
    public function manualOverride(Request $request)
    {
        $request->validate([
            'teacher_id'      => 'required|exists:teachers,id',
            'subject_id'      => 'required|exists:subjects,id',
            'override_reason' => 'required|string|max:500',
            'assigned_day'    => 'nullable|string|max:10',
            'assigned_time'   => 'nullable|string|max:30',
        ]);

        $teacher = Teacher::findOrFail($request->teacher_id);
        $subject = Subject::findOrFail($request->subject_id);

        // Server-side slot conflict check — block if day+time already occupied
        if ($request->assigned_day && $request->assigned_time) {
            $conflict = Assignment::where('teacher_id', $teacher->id)
                ->where('assigned_day', $request->assigned_day)
                ->where('assigned_time', $request->assigned_time)
                ->whereIn('status', ['approved', 'flagged', 'pending'])
                ->where('subject_id', '!=', $subject->id) // allow re-saving same subject
                ->with('subject')
                ->first();

            if ($conflict) {
                return back()->with([
                    'status'  => 'error',
                    'message' => "❌ Schedule conflict: {$request->assigned_day} at {$request->assigned_time} is already occupied by '{$conflict->subject->name}' for {$teacher->name}. Please choose a different slot.",
                ])->withInput();
            }
        }

        // Check for overload BEFORE adding
        $newTotal   = $teacher->total_assigned_units + $subject->units;
        $isOverload = $newTotal > $teacher->max_units;

        $dayTime   = $request->assigned_day && $request->assigned_time
            ? " Scheduled: {$request->assigned_day} at {$request->assigned_time}."
            : '';

        $rationale = "Manual override by Program Chair. Reason: {$request->override_reason}.{$dayTime} "
                   . "Teacher expertise: [" . implode(', ', $teacher->expertise ?? []) . "].";

        // Add/update assignment for this subject (keeps other assignments intact)
        Assignment::updateOrCreate(
            ['subject_id' => $subject->id],
            [
                'teacher_id'      => $teacher->id,
                'units'           => $subject->units,
                'rationale'       => $rationale,
                'match_score'     => 100,
                'match_type'      => 'manual_override',
                'assigned_day'    => $request->assigned_day,
                'assigned_time'   => $request->assigned_time,
                'is_overload'     => $isOverload,
                'status'          => $isOverload ? 'flagged' : 'approved',
                'override_reason' => $request->override_reason,
                'overridden_by'   => 'Program Chair',
            ]
        );

        $subject->update(['status' => 'assigned']);

        // If a day+time was provided, append it to the teacher's availability if not already there
        if ($request->assigned_day && $request->assigned_time) {
            $slotKey  = strtolower($request->assigned_day) . ':' . $request->assigned_time;
            $existing = $teacher->availability ?? [];
            if (!in_array($slotKey, $existing)) {
                $existing[] = $slotKey;
                $teacher->update(['availability' => $existing]);
            }
        }

        AuditLog::record(
            'Manual Override Applied',
            'assignment',
            "Override: {$teacher->name} → {$subject->name}.{$dayTime} Reason: {$request->override_reason}",
            $isOverload ? 'warning' : 'success'
        );

        $msg = "✅ {$subject->name} added to {$teacher->name}'s load.";
        if ($request->assigned_day && $request->assigned_time) {
            $msg .= " Scheduled: {$request->assigned_day} at {$request->assigned_time}.";
        }
        if ($isOverload) $msg .= ' ⚠ Overload warning.';

        return back()->with([
            'status'  => $isOverload ? 'warning' : 'success',
            'message' => $msg,
        ]);
    }

    /**
     * Clear all assignments and reset subjects/teachers
     */
    public function clearAll()
    {
        Assignment::truncate();
        Subject::query()->update(['status' => 'unassigned']);
        Teacher::query()->update(['current_units' => 0]);

        AuditLog::record('All Assignments Cleared', 'assignment', 'All assignments cleared and subjects reset', 'warning');

        return back()->with(['status' => 'success', 'message' => 'All assignments cleared.']);
    }

    /**
     * Data validation summary page
     */
    public function validation()
    {
        $teacherStats = [
            'total'            => Teacher::count(),
            'active'           => Teacher::where('status', 'active')->count(),
            'no_expertise'     => Teacher::where('expertise', '[]')->orWhereNull('expertise')->count(),
        ];

        $subjectStats = [
            'total'            => Subject::count(),
            'unassigned'       => Subject::where('status', 'unassigned')->count(),
            'no_expertise_req' => Subject::where('required_expertise', '[]')->orWhereNull('required_expertise')->count(),
        ];

        $recentLogs = AuditLog::orderBy('created_at', 'desc')->limit(15)->get();

        return view('validation', compact('teacherStats', 'subjectStats', 'recentLogs'));
    }
}