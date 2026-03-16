<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\Teacher;
use App\Models\Subject;
use Illuminate\Support\Facades\DB;

class ReportGeneratorService
{
    /**
     * Generate Load Assignment Report as CSV
     */
    public function generateCsv(): string
    {
        $assignments = Assignment::with(['teacher', 'subject'])
            ->whereIn('status', ['approved', 'flagged', 'pending'])
            ->orderBy('teacher_id')
            ->get();

        $output = fopen('php://temp', 'r+');

        // Headers
        fputcsv($output, [
            'Teacher Name', 'Employee ID', 'Department',
            'Subject Code', 'Subject Name', 'Units',
            'Total Load', 'Max Units', 'Load %',
            'Match Type', 'Match Score', 'Status',
            'Rationale', 'Overload Flag'
        ]);

        foreach ($assignments as $a) {
            $teacher = $a->teacher;
            if (!$teacher) continue;

            fputcsv($output, [
                $teacher->name,
                $teacher->employee_id,
                $teacher->department ?? 'N/A',
                $a->subject->code ?? 'N/A',
                $a->subject->name ?? 'N/A',
                $a->units,
                $teacher->total_assigned_units,
                $teacher->max_units,
                $teacher->load_percentage . '%',
                $a->match_type_label,
                $a->match_score . '/100',
                strtoupper($a->status),
                $a->rationale ?? 'N/A',
                $a->is_overload ? 'OVERLOAD' : 'Normal'
            ]);
        }

        rewind($output);
        $content = stream_get_contents($output);
        fclose($output);

        return $content;
    }

    /**
     * Generate Load Assignment Report HTML (for PDF)
     */
    public function generateReportHtml(string $academicYear, string $semester): string
    {
        $teachers = Teacher::with(['assignments' => function($q) {
            $q->with('subject')->whereIn('status', ['approved', 'flagged', 'pending']);
        }])->where('status', 'active')->orderBy('name')->get();

        $totalAssigned = Assignment::whereIn('status', ['approved', 'flagged', 'pending'])->count();
        $overloaded = Assignment::where('is_overload', true)->count();
        $flagged = Assignment::where('status', 'flagged')->count();

        $generatedAt = now()->format('F d, Y H:i A');

        $html = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Load Assignment Report</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #2d2d2d; margin: 20px; }
        .header { text-align: center; border-bottom: 3px solid #800020; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { color: #800020; font-size: 18px; margin: 0; }
        .header p { margin: 3px 0; color: #666; }
        .summary { display: flex; gap: 20px; margin-bottom: 20px; }
        .stat-box { border: 1px solid #ddd; border-radius: 6px; padding: 10px 15px; flex: 1; text-align: center; }
        .stat-box .value { font-size: 24px; font-weight: bold; color: #800020; }
        .stat-box .label { color: #666; font-size: 10px; }
        .teacher-section { margin-bottom: 20px; border: 1px solid #e0e0e0; border-radius: 6px; overflow: hidden; }
        .teacher-header { background: #800020; color: white; padding: 8px 12px; display: flex; justify-content: space-between; }
        .teacher-header .name { font-weight: bold; font-size: 12px; }
        .teacher-header .load { font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f5f5f5; padding: 6px 10px; text-align: left; font-size: 10px; border-bottom: 1px solid #ddd; }
        td { padding: 5px 10px; border-bottom: 1px solid #f0f0f0; font-size: 10px; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 9px; font-weight: bold; }
        .badge-green { background: #d1fae5; color: #065f46; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-yellow { background: #fef3c7; color: #92400e; }
        .overload-row { background: #fff5f5; }
        .rationale { color: #666; font-style: italic; font-size: 9px; max-width: 200px; }
        .footer { margin-top: 30px; border-top: 1px solid #ddd; padding-top: 10px; color: #888; font-size: 9px; text-align: center; }
        .overload-warning { background: #fee2e2; border: 1px solid #fca5a5; padding: 4px 8px; border-radius: 4px; color: #991b1b; font-size: 9px; display: inline-block; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Global Reciprocal College — SmartLoad</h1>
        <p>Faculty Load Assignment Report</p>
        <p>{$academicYear} | {$semester}</p>
        <p>Generated: {$generatedAt}</p>
    </div>

    <div class="summary">
        <div class="stat-box"><div class="value">{$teachers->count()}</div><div class="label">Total Faculty</div></div>
        <div class="stat-box"><div class="value">{$totalAssigned}</div><div class="label">Assignments</div></div>
        <div class="stat-box"><div class="value">{$flagged}</div><div class="label">Flagged</div></div>
        <div class="stat-box"><div class="value">{$overloaded}</div><div class="label">Overloads</div></div>
    </div>
HTML;

        foreach ($teachers as $teacher) {
            if ($teacher->assignments->isEmpty()) continue;

            $loadPct = $teacher->load_percentage;
            $loadColor = $loadPct >= 90 ? '#dc2626' : ($loadPct >= 75 ? '#d97706' : '#16a34a');
            $totalUnits = $teacher->total_assigned_units;

            $html .= <<<SECTION
    <div class="teacher-section">
        <div class="teacher-header">
            <div>
                <div class="name">{$teacher->name}</div>
                <div>{$teacher->employee_id} | {$teacher->department}</div>
            </div>
            <div class="load">
                <div>Total Load: {$totalUnits} / {$teacher->max_units} units</div>
                <div style="color: {$loadColor}; font-weight: bold;">{$loadPct}% Capacity</div>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Subject Code</th>
                    <th>Subject Name</th>
                    <th>Units</th>
                    <th>Match Type</th>
                    <th>Score</th>
                    <th>Status</th>
                    <th>Rationale</th>
                </tr>
            </thead>
            <tbody>
SECTION;

            foreach ($teacher->assignments as $assignment) {
                $subject = $assignment->subject;
                if (!$subject) continue;

                $rowClass = $assignment->is_overload ? 'overload-row' : '';
                $badgeClass = match($assignment->status) {
                    'approved' => 'badge-green',
                    'flagged' => 'badge-red',
                    default => 'badge-yellow'
                };
                $statusLabel = strtoupper($assignment->status);

                $html .= <<<ROW
                <tr class="{$rowClass}">
                    <td>{$subject->code}</td>
                    <td>{$subject->name}</td>
                    <td>{$assignment->units}</td>
                    <td>{$assignment->match_type_label}</td>
                    <td>{$assignment->match_score}/100</td>
                    <td><span class="badge {$badgeClass}">{$statusLabel}</span></td>
                    <td class="rationale">{$assignment->rationale}</td>
                </tr>
ROW;
            }

            $html .= '</tbody></table></div>';
        }

        $html .= <<<FOOTER
    <div class="footer">
        <p>This report was generated by SmartLoad AI Assignment System | Global Reciprocal College</p>
        <p>© 2026 GRC — Confidential Academic Document</p>
    </div>
</body>
</html>
FOOTER;

        return $html;
    }

    /**
     * Build teacher load summary
     */
    public function getLoadSummary(): array
    {
        return Teacher::with(['assignments' => function($q) {
            $q->whereIn('status', ['approved', 'flagged', 'pending'])->with('subject');
        }])->where('status', 'active')->get()->map(function($teacher) {
            return [
                'teacher' => $teacher,
                'assignments' => $teacher->assignments,
                'total_units' => $teacher->total_assigned_units,
                'max_units' => $teacher->max_units,
                'load_percentage' => $teacher->load_percentage,
                'is_overloaded' => $teacher->is_overloaded,
            ];
        })->toArray();
    }
}
