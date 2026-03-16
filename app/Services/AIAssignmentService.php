<?php

namespace App\Services;

use App\Models\Teacher;
use App\Models\Subject;
use App\Models\Assignment;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIAssignmentService
{
    private string $apiKey;
    private string $model = 'claude-sonnet-4-20250514';

    public function __construct()
    {
        $this->apiKey = config('services.anthropic.key', env('ANTHROPIC_API_KEY'));
    }

    public function generateAssignments(): array
    {
        $teachers = Teacher::where('status', 'active')->get();
        $subjects  = Subject::where('status', 'unassigned')->get();

        if ($teachers->isEmpty() || $subjects->isEmpty()) {
            return ['success' => false, 'message' => 'No teachers or subjects available for assignment.'];
        }

        // Always use smart fallback — it handles slot assignment properly
        return $this->generateSmartFallback($teachers, $subjects);
    }

    /**
     * Parse availability array into grouped day => [times] structure.
     * Handles format: "Mon:7:30AM-9:00AM"
     */
    private function parseAvailability(array $slots): array
    {
        $grouped = [];
        foreach ($slots as $slot) {
            $slot = trim($slot);
            if (str_contains($slot, ':')) {
                $colonPos = strpos($slot, ':');
                $day      = strtolower(trim(substr($slot, 0, $colonPos)));
                $time     = trim(substr($slot, $colonPos + 1));
                if ($day && $time) {
                    $grouped[$day][] = $time;
                }
            }
        }
        return $grouped;
    }

    /**
     * Smart rule-based assignment that respects professor availability slots.
     * Each subject is assigned to a SPECIFIC day+time from the professor's schedule.
     * No two subjects share the same slot for the same professor.
     */
    private function generateSmartFallback($teachers, $subjects): array
    {
        $assignments = [];

        // Track: units used per teacher, and which slots are already taken
        $unitTracker = $teachers->mapWithKeys(fn($t) => [$t->id => $t->total_assigned_units])->toArray();
        // $slotTracker[$teacherId] = [ 'mon_7:30AM-9:00AM' => true, ... ]
        $slotTracker = $teachers->mapWithKeys(fn($t) => [$t->id => []])->toArray();

        foreach ($subjects as $subject) {
            $requiredExp = array_map('strtolower', $subject->required_expertise ?? []);
            $bestTeacher   = null;
            $bestScore     = -1;
            $bestMatchType = 'availability';
            $bestDay       = null;
            $bestTime      = null;

            foreach ($teachers as $teacher) {
                $used      = $unitTracker[$teacher->id] ?? 0;
                $available = $teacher->max_units - $used;
                if ($available < $subject->units) continue;

                // Parse teacher's availability into day => [times]
                $avail   = $this->parseAvailability($teacher->availability ?? []);
                if (empty($avail)) continue; // skip teachers with no availability set

                // Find a free slot for this teacher
                $freeDay  = null;
                $freeTime = null;
                foreach ($avail as $day => $times) {
                    foreach ($times as $time) {
                        $slotKey = $day . '_' . $time;
                        if (empty($slotTracker[$teacher->id][$slotKey])) {
                            $freeDay  = $day;
                            $freeTime = $time;
                            break 2;
                        }
                    }
                }
                if (!$freeDay) continue; // all slots taken for this teacher

                // Score: expertise overlap
                $teacherExp       = array_map('strtolower', $teacher->expertise ?? []);
                $expertiseMatches = count(array_intersect($requiredExp, $teacherExp));
                $deptMatch        = strtolower($teacher->department ?? '') === strtolower($subject->department ?? '');
                $capacityScore    = $teacher->max_units > 0 ? ($available / $teacher->max_units) * 2 : 0;
                $score            = ($expertiseMatches * 10) + ($deptMatch ? 3 : 0) + $capacityScore;

                if ($score > $bestScore) {
                    $bestScore     = $score;
                    $bestTeacher   = $teacher;
                    $bestMatchType = $expertiseMatches > 0 ? 'expertise' : 'availability';
                    $bestDay       = $freeDay;
                    $bestTime      = $freeTime;
                }
            }

            if (!$bestTeacher || !$bestDay) continue;

            // Calculate match score 0-100
            $maxPossible = (count($requiredExp) * 10) + 5;
            $matchScore  = $maxPossible > 0
                ? (int) min(100, max(40, round(($bestScore / $maxPossible) * 100)))
                : 60;

            // Build rationale
            $tExp      = implode(', ', $bestTeacher->expertise ?? []);
            $sExp      = implode(', ', $subject->required_expertise ?? []);
            $used      = $unitTracker[$bestTeacher->id];
            $max       = $bestTeacher->max_units;
            $dayLabel  = ucfirst($bestDay);

            $rationale = $bestMatchType === 'expertise'
                ? "{$bestTeacher->name} assigned to {$subject->name} on {$dayLabel} at {$bestTime} — expertise match: [{$tExp}] aligns with [{$sExp}]. Load: {$used}/{$max} units."
                : "{$bestTeacher->name} assigned to {$subject->name} on {$dayLabel} at {$bestTime} — department/availability match ({$bestTeacher->department}). Load: {$used}/{$max} units.";

            $assignments[] = [
                'teacher_id'   => $bestTeacher->id,
                'subject_id'   => $subject->id,
                'match_score'  => $matchScore,
                'match_type'   => $bestMatchType,
                'assigned_day' => $dayLabel,
                'assigned_time'=> $bestTime,
                'rationale'    => $rationale,
            ];

            // Mark slot as used and add units
            $slotKey = $bestDay . '_' . $bestTime;
            $slotTracker[$bestTeacher->id][$slotKey] = true;
            $unitTracker[$bestTeacher->id] += $subject->units;
        }

        $saved = $this->saveAssignments($assignments, $teachers, $subjects);

        AuditLog::record(
            'SmartLoad Assignment Generated',
            'assignment',
            "Generated {$saved} assignments with specific day/time slots from professor availability.",
            'success',
            ['total_assignments' => $saved]
        );

        return [
            'success'             => true,
            'assignments_created' => $saved,
            'message'             => "SmartLoad generated {$saved} assignments with specific schedule slots.",
        ];
    }

    private function saveAssignments(array $aiAssignments, $teachers, $subjects): int
    {
        $saved       = 0;
        $unitTracker = [];

        foreach ($aiAssignments as $assignment) {
            $teacherId = $assignment['teacher_id'] ?? null;
            $subjectId = $assignment['subject_id'] ?? null;
            if (!$teacherId || !$subjectId) continue;

            $teacher = $teachers->find($teacherId);
            $subject = $subjects->find($subjectId);
            if (!$teacher || !$subject) continue;

            if (!isset($unitTracker[$teacherId])) {
                $unitTracker[$teacherId] = $teacher->total_assigned_units;
            }

            $newTotal   = $unitTracker[$teacherId] + $subject->units;
            $isOverload = $newTotal > $teacher->max_units;

            Assignment::updateOrCreate(
                ['subject_id' => $subjectId],
                [
                    'teacher_id'    => $teacherId,
                    'units'         => $subject->units,
                    'rationale'     => $assignment['rationale'] ?? 'Auto-generated assignment',
                    'match_score'   => $assignment['match_score'] ?? 75,
                    'match_type'    => $assignment['match_type'] ?? 'expertise',
                    'assigned_day'  => $assignment['assigned_day'] ?? null,
                    'assigned_time' => $assignment['assigned_time'] ?? null,
                    'is_overload'   => $isOverload,
                    'status'        => $isOverload ? 'flagged' : 'approved',
                ]
            );

            $subject->update(['status' => 'assigned']);
            $unitTracker[$teacherId] = $newTotal;
            $saved++;
        }

        return $saved;
    }

    public function analyzeManualOverride(Teacher $teacher, Subject $subject, string $reason): string
    {
        return "Manual override by Program Chair. Reason: {$reason}. "
            . "Teacher: {$teacher->name} (Expertise: " . implode(', ', $teacher->expertise ?? []) . "). "
            . "Subject: {$subject->name}.";
    }
}