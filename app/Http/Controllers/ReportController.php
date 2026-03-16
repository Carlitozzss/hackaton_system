<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Teacher;
use App\Models\AuditLog;
use App\Services\ReportGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function __construct(private ReportGeneratorService $generator) {}

    public function index()
    {
        $reports = AuditLog::where('module', 'report')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $reportStats = [
            'total_generated' => AuditLog::where('module', 'report')->count(),
            'this_month'      => AuditLog::where('module', 'report')
                ->whereMonth('created_at', now()->month)->count(),
        ];

        $assignmentSummary = [
            'total'    => Assignment::count(),
            'approved' => Assignment::where('status', 'approved')->count(),
            'flagged'  => Assignment::where('status', 'flagged')->count(),
            'pending'  => Assignment::where('status', 'pending')->count(),
        ];

        // Load all teachers for the single-professor export dropdown
        $teachers = Teacher::where('status', 'active')->orderBy('name')->get();

        return view('reports', compact('reports', 'reportStats', 'assignmentSummary', 'teachers'));
    }

    /** Export ALL professors as CSV */
    public function exportCsv()
    {
        $content = $this->generator->generateCsv();

        AuditLog::record('Report Exported as CSV', 'report', 'Full Load Assignment Report exported as CSV', 'success');

        return response($content, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="load_assignment_report_' . now()->format('Y-m-d_His') . '.csv"',
        ]);
    }

    /** Export ALL professors as HTML */
    public function exportHtml()
    {
        $academicYear = DB::table('settings')->where('key', 'academic_year')->value('value') ?? '2025-2026';
        $semester     = DB::table('settings')->where('key', 'semester')->value('value') ?? 'First Semester';
        $html         = $this->generator->generateReportHtml($academicYear, $semester);

        AuditLog::record('Report Exported as HTML', 'report', 'Full Load Assignment Report exported as HTML', 'success');

        return response($html, 200, [
            'Content-Type'        => 'text/html',
            'Content-Disposition' => 'attachment; filename="load_assignment_report_' . now()->format('Y-m-d') . '.html"',
        ]);
    }

    /** Export a SINGLE professor's report as CSV */
    public function exportSingleCsv(Teacher $teacher)
    {
        $assignments = Assignment::with('subject')
            ->where('teacher_id', $teacher->id)
            ->whereIn('status', ['approved', 'flagged', 'pending'])
            ->get();

        $output = fopen('php://temp', 'r+');

        fputcsv($output, [
            'Teacher Name', 'Employee ID', 'Department',
            'Subject Code', 'Subject Name', 'Units',
            'Assigned Day', 'Assigned Time',
            'Total Load', 'Max Units', 'Load %',
            'Match Type', 'Match Score', 'Status',
            'Rationale', 'Overload Flag'
        ]);

        foreach ($assignments as $a) {
            fputcsv($output, [
                $teacher->name,
                $teacher->employee_id,
                $teacher->department ?? 'N/A',
                $a->subject->code ?? 'N/A',
                $a->subject->name ?? 'N/A',
                $a->units,
                $a->assigned_day  ?? 'N/A',
                $a->assigned_time ?? 'N/A',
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

        AuditLog::record(
            'Single Professor Report Exported',
            'report',
            "CSV report exported for {$teacher->name}",
            'success'
        );

        $filename = 'report_' . str_replace(' ', '_', strtolower($teacher->name)) . '_' . now()->format('Y-m-d') . '.csv';

        return response($content, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /** Export a SINGLE professor's report as HTML (print-ready) */
    public function exportSingleHtml(Teacher $teacher)
    {
        $academicYear = DB::table('settings')->where('key', 'academic_year')->value('value') ?? '2025-2026';
        $semester     = DB::table('settings')->where('key', 'semester')->value('value') ?? 'First Semester';

        $assignments = Assignment::with('subject')
            ->where('teacher_id', $teacher->id)
            ->whereIn('status', ['approved', 'flagged', 'pending'])
            ->get();

        $total    = $teacher->total_assigned_units;
        $max      = $teacher->max_units;
        $pct      = $teacher->load_percentage;
        $barColor = $pct >= 90 ? '#dc2626' : ($pct >= 75 ? '#d97706' : '#16a34a');
        $genAt    = now()->format('F d, Y h:i A');

        // Build availability display
        $avail    = $teacher->availability ?? [];
        $avLines  = [];
        $grouped  = [];
        foreach ($avail as $slot) {
            $slot = trim($slot);
            if (str_contains($slot, ':')) {
                $cp  = strpos($slot, ':');
                $d   = ucfirst(strtolower(trim(substr($slot, 0, $cp))));
                $tm  = trim(substr($slot, $cp + 1));
                $grouped[$d][] = $tm;
            }
        }
        foreach ($grouped as $day => $times) {
            $avLines[] = "<strong>{$day}:</strong> " . implode(', ', $times);
        }
        $availHtml = implode('<br>', $avLines) ?: 'Not set';

        $rows = '';
        foreach ($assignments as $a) {
            $overloadBadge = $a->is_overload ? '<span style="color:#dc2626;font-weight:bold">⚠ OVERLOAD</span>' : '';
            $statusStyle   = $a->status === 'flagged'
                ? 'background:#fee2e2;color:#991b1b'
                : 'background:#d1fae5;color:#065f46';

            $rows .= "<tr>
                <td>{$a->subject->code}</td>
                <td>{$a->subject->name}</td>
                <td style='text-align:center'>{$a->units}</td>
                <td>{$a->assigned_day}</td>
                <td>{$a->assigned_time}</td>
                <td>{$a->match_type_label}</td>
                <td style='text-align:center'>{$a->match_score}/100</td>
                <td><span style='padding:2px 8px;border-radius:10px;font-size:9px;font-weight:bold;{$statusStyle}'>"
                    . strtoupper($a->status) . "</span> {$overloadBadge}</td>
                <td style='font-size:9px;color:#666'>{$a->rationale}</td>
            </tr>";
        }

        $expTags = implode(', ', $teacher->expertise ?? []);

        $html = <<<HTML
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Load Report — {$teacher->name}</title>
<style>
  body { font-family: Arial, sans-serif; font-size: 11px; color: #2d2d2d; margin: 20px; }
  .header { text-align:center; border-bottom: 3px solid #800020; padding-bottom: 15px; margin-bottom: 20px; }
  .header h1 { color: #800020; font-size: 18px; margin: 0 0 4px; }
  .header p { margin: 2px 0; color: #666; }
  .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px; }
  .info-box { border: 1px solid #e0e0e0; border-radius: 6px; padding: 12px 16px; }
  .info-box .label { font-size: 10px; color: #999; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 4px; }
  .info-box .value { font-size: 13px; font-weight: bold; color: #2d2d2d; }
  .load-bar-bg { background: #e5e7eb; border-radius: 99px; height: 8px; margin-top: 6px; }
  .load-bar-fill { background: {$barColor}; height: 8px; border-radius: 99px; width: {$pct}%; }
  table { width: 100%; border-collapse: collapse; margin-top: 10px; }
  th { background: #800020; color: white; padding: 6px 10px; text-align: left; font-size: 10px; }
  td { padding: 5px 10px; border-bottom: 1px solid #f0f0f0; font-size: 10px; }
  tr:nth-child(even) td { background: #fafafa; }
  .footer { margin-top: 30px; border-top: 1px solid #ddd; padding-top: 10px; color: #aaa; font-size: 9px; text-align: center; }
</style>
</head>
<body>
<div class="header">
  <h1>Global Reciprocal College — SmartLoad</h1>
  <p>Individual Faculty Load Assignment Report</p>
  <p>{$academicYear} · {$semester}</p>
  <p>Generated: {$genAt}</p>
</div>

<div class="info-grid">
  <div class="info-box">
    <div class="label">Faculty Name</div>
    <div class="value">{$teacher->name}</div>
    <div style="color:#888;font-size:10px;margin-top:2px">{$teacher->employee_id} · {$teacher->department}</div>
  </div>
  <div class="info-box">
    <div class="label">Teaching Load</div>
    <div class="value" style="color:{$barColor}">{$total} / {$max} units ({$pct}%)</div>
    <div class="load-bar-bg"><div class="load-bar-fill"></div></div>
  </div>
  <div class="info-box">
    <div class="label">Expertise Areas</div>
    <div class="value" style="font-size:11px;font-weight:normal">{$expTags}</div>
  </div>
  <div class="info-box">
    <div class="label">Availability Schedule</div>
    <div style="font-size:10px;line-height:1.6">{$availHtml}</div>
  </div>
</div>

<table>
  <thead>
    <tr>
      <th>Code</th>
      <th>Subject Name</th>
      <th>Units</th>
      <th>Day</th>
      <th>Time</th>
      <th>Match Type</th>
      <th>Score</th>
      <th>Status</th>
      <th>Rationale</th>
    </tr>
  </thead>
  <tbody>{$rows}</tbody>
</table>

<div class="footer">
  SmartLoad AI Assignment System · Global Reciprocal College · Confidential Academic Document
</div>
</body>
</html>
HTML;

        AuditLog::record(
            'Single Professor Report Exported',
            'report',
            "HTML report exported for {$teacher->name}",
            'success'
        );

        $filename = 'report_' . str_replace(' ', '_', strtolower($teacher->name)) . '_' . now()->format('Y-m-d') . '.html';

        return response($html, 200, [
            'Content-Type'        => 'text/html',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function viewReport()
    {
        $academicYear = DB::table('settings')->where('key', 'academic_year')->value('value') ?? '2025-2026';
        $semester     = DB::table('settings')->where('key', 'semester')->value('value') ?? 'First Semester';
        $loadSummary  = $this->generator->getLoadSummary();

        return view('reports.view', compact('loadSummary', 'academicYear', 'semester'));
    }
}