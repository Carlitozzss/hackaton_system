<?php

namespace App\Services;

use App\Models\Teacher;
use App\Models\Subject;
use App\Models\AuditLog;
use Illuminate\Http\UploadedFile;

class CsvParserService
{
    /**
     * Parse teacher CSV file
     */
    public function parseTeachers(UploadedFile $file): array
    {
        $rows    = $this->parseCsvFile($file);
        $imported = 0;
        $errors   = [];
        $warnings = [];

        foreach ($rows as $index => $row) {
            $lineNum = $index + 2;

            $employeeId = $this->getValue($row, ['employee_id', 'Employee ID', 'EmployeeID', 'employee id']);
            $name       = $this->getValue($row, ['name', 'Name', 'Full Name', 'full_name']);

            if (empty($name)) {
                $errors[] = "Line {$lineNum}: Missing teacher name — row skipped.";
                continue;
            }
            if (empty($employeeId)) {
                $errors[] = "Line {$lineNum}: Missing employee ID for '{$name}' — row skipped.";
                continue;
            }

            $email        = $this->getValue($row, ['email', 'Email', 'Email Address']);
            $department   = $this->getValue($row, ['department', 'Department', 'dept']);
            $expertiseRaw = $this->getValue($row, ['expertise', 'Expertise', 'expertise_areas', 'Expertise Areas']);
            $maxUnits     = (int) ($this->getValue($row, ['max_units', 'Max Units', 'maximum_units']) ?: 21);
            $availability = $this->getValue($row, ['availability', 'Availability', 'available_days']);

            $expertise       = array_values(array_filter(array_map('trim', explode(',', $expertiseRaw ?: ''))));
            $availabilityArr = $availability ? array_values(array_filter(array_map('trim', explode(',', $availability)))) : [];

            if ($maxUnits > 35) {
                $warnings[] = "Line {$lineNum}: {$name} has unusually high max_units ({$maxUnits}).";
            }

            try {
                Teacher::updateOrCreate(
                    ['employee_id' => $employeeId],
                    [
                        'name'         => $name,
                        'email'        => $email,
                        'department'   => $department,
                        'expertise'    => $expertise,
                        'max_units'    => $maxUnits,
                        'availability' => $availabilityArr,
                        'status'       => 'active',
                    ]
                );
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Line {$lineNum}: Failed to save '{$name}' — " . $e->getMessage();
            }
        }

        AuditLog::record(
            'Teachers CSV Imported', 'upload',
            "Imported {$imported} teacher records from " . $file->getClientOriginalName(),
            empty($errors) ? 'success' : 'warning',
            ['imported' => $imported, 'errors' => count($errors), 'warnings' => count($warnings)]
        );

        return compact('imported', 'errors', 'warnings');
    }

    /**
     * Parse subject CSV file
     */
    public function parseSubjects(UploadedFile $file): array
    {
        $rows     = $this->parseCsvFile($file);
        $imported = 0;
        $errors   = [];
        $warnings = [];

        foreach ($rows as $index => $row) {
            $lineNum = $index + 2;

            $code = $this->getValue($row, ['code', 'Code', 'subject_code', 'Subject Code', 'Course Code']);
            $name = $this->getValue($row, ['name', 'Name', 'subject_name', 'Subject Name', 'Course Name']);

            if (empty($code) || empty($name)) {
                $errors[] = "Line {$lineNum}: Missing subject code or name — row skipped.";
                continue;
            }

            $units        = (int) ($this->getValue($row, ['units', 'Units', 'credit_units', 'Credits']) ?: 3);
            $department   = $this->getValue($row, ['department', 'Department', 'dept']);
            $description  = $this->getValue($row, ['description', 'Description']);
            $expertiseRaw = $this->getValue($row, ['required_expertise', 'Required Expertise', 'expertise', 'Expertise Tags']);
            $prereqsRaw   = $this->getValue($row, ['prerequisites', 'Prerequisites', 'prereqs']);

            $requiredExpertise = array_values(array_filter(array_map('trim', explode(',', $expertiseRaw ?: ''))));
            $prerequisites     = array_values(array_filter(array_map('trim', explode(',', $prereqsRaw ?: ''))));

            if ($units > 6) {
                $warnings[] = "Line {$lineNum}: {$name} has {$units} units which is unusually high.";
            }

            try {
                Subject::updateOrCreate(
                    ['code' => $code],
                    [
                        'name'               => $name,
                        'units'              => $units,
                        'department'         => $department,
                        'description'        => $description,
                        'required_expertise' => $requiredExpertise,
                        'prerequisites'      => $prerequisites,
                        'status'             => 'unassigned',
                    ]
                );
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Line {$lineNum}: Failed to save '{$name}' — " . $e->getMessage();
            }
        }

        AuditLog::record(
            'Subjects CSV Imported', 'upload',
            "Imported {$imported} subject records from " . $file->getClientOriginalName(),
            empty($errors) ? 'success' : 'warning',
            ['imported' => $imported, 'errors' => count($errors)]
        );

        return compact('imported', 'errors', 'warnings');
    }

    /**
     * Parse a CSV file safely — handles rows with missing columns without crashing
     */
    private function parseCsvFile(UploadedFile $file): array
    {
        $rows    = [];
        $headers = [];
        $path    = $file->getRealPath();

        if (($handle = fopen($path, 'r')) === false) {
            return [];
        }

        $lineNum = 0;
        while (($data = fgetcsv($handle, 10000, ',')) !== false) {
            // Skip completely empty lines
            if (empty(array_filter($data, fn($v) => trim($v) !== ''))) {
                continue;
            }

            if ($lineNum === 0) {
                // Header row — strip BOM and trim
                $headers = array_map(function($h) {
                    return trim(str_replace("\xEF\xBB\xBF", '', $h)); // strip UTF-8 BOM
                }, $data);
            } else {
                $headerCount = count($headers);
                $dataCount   = count($data);

                if ($headerCount === 0) continue;

                // Pad short rows with empty strings instead of crashing
                if ($dataCount < $headerCount) {
                    $data = array_pad($data, $headerCount, '');
                }

                // Truncate rows that are too long
                if ($dataCount > $headerCount) {
                    $data = array_slice($data, 0, $headerCount);
                }

                $rows[] = array_combine($headers, $data);
            }
            $lineNum++;
        }

        fclose($handle);
        return $rows;
    }

    private function getValue(array $row, array $keys): ?string
    {
        foreach ($keys as $key) {
            if (isset($row[$key]) && trim($row[$key]) !== '') {
                return trim($row[$key]);
            }
        }
        return null;
    }
}