# 🎓 SmartLoad — AI-Powered Faculty Load Assignment System
### Global Reciprocal College · Hackathon Project

SmartLoad automates faculty load assignment using **Claude AI** (Anthropic). It reads teacher profiles and subject catalogs from CSV files, automatically matches teachers to subjects prioritizing expertise first, then availability, and generates a complete Load Assignment Report — all in under 5 minutes.

---

## 🏗 Tech Stack

| Layer       | Technology                          |
|-------------|-------------------------------------|
| Backend     | **Laravel 11** (PHP 8.2+)           |
| Frontend    | **Tailwind CSS v3** (CDN), Lucide Icons |
| Database    | **SQLite** (zero-config)            |
| AI Engine   | **Anthropic Claude** (Sonnet 4)     |
| Export      | CSV, HTML (print-to-PDF)            |

---

## ⚡ Quick Start (5 minutes)

### 1. Requirements
```bash
php --version    # PHP 8.2+
composer --version
```

### 2. Clone & Install
```bash
git clone <repo-url> smartload
cd smartload
composer install
```

### 3. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and add your Anthropic API key:
```env
ANTHROPIC_API_KEY=sk-ant-xxxxxxxxxxxxxxxx
```

Get your API key at: https://console.anthropic.com

### 4. Database Setup (SQLite — no config needed)
```bash
touch database/database.sqlite
php artisan migrate
```

### 5. Run
```bash
php artisan serve
# Open http://localhost:8000
```

---

## 📋 How to Use

### Step 1 — Upload CSV Files
Go to **Upload Files** and upload:
- **Teachers CSV** — faculty profiles with expertise tags
- **Subjects CSV** — course catalog with required expertise

Download sample templates from the Upload page.

### Step 2 — Validate Data
Go to **Data Validation** to check that all records loaded correctly and the AI engine is ready.

### Step 3 — Run AI SmartLoad
Go to **AI Assignment** and click **"Run AI SmartLoad"**.

Claude AI will:
1. Analyze all teacher expertise vs. subject requirements
2. Calculate optimal matches (expertise score 0-100)
3. Respect teaching unit limits
4. Flag overloads automatically
5. Generate rationale for every assignment

### Step 4 — Review & Override
- **Approve** AI assignments you agree with
- **Reject** assignments to return subjects to the pool
- **Manual Override** — assign any teacher to any subject with a logged reason

### Step 5 — Export Report
Go to **Reports** and:
- Download **CSV** (Excel-compatible)
- Download **HTML** (print as PDF from browser)
- View **full report** in browser

---

## 📁 CSV File Formats

### teachers.csv
```csv
employee_id,name,email,department,expertise,max_units,availability
EMP001,Dr. Maria Santos,m.santos@grc.edu.ph,Mathematics,"Mathematics,Calculus,Statistics",21,"MWF,TTH"
```

**Required columns:** `employee_id`, `name`
**Optional:** `email`, `department`, `expertise` (comma-separated tags), `max_units` (default: 21), `availability`

### subjects.csv
```csv
code,name,units,department,required_expertise,prerequisites
MATH101,College Algebra,3,Mathematics,"Mathematics,Algebra",""
```

**Required columns:** `code`, `name`
**Optional:** `units` (default: 3), `department`, `required_expertise` (comma-separated), `prerequisites`

---

## 🤖 AI Assignment Logic

The AI engine (Claude Sonnet 4) receives all teacher and subject data and applies this logic:

```
Priority 1: Expertise Match
  → Teacher's expertise tags ∩ Subject's required_expertise
  → Higher overlap = Higher match_score

Priority 2: Availability
  → Teacher's available unit capacity
  → Prefer teachers with more remaining units

Priority 3: Department Match
  → Fallback when no expertise match found

Result:
  → Each assignment gets: match_score (0-100), match_type, rationale
  → Overloads (>max_units) are automatically flagged
  → Program Chair reviews and approves/rejects/overrides
```

---

## 📊 Report Contents

The Load Assignment Report includes:
- ✅ Teacher name + Employee ID + Department
- ✅ All assigned subjects + units per subject
- ✅ Total teaching load vs. maximum allowed
- ✅ Load percentage (with visual bar)
- ✅ Assignment rationale (AI-generated explanation)
- ✅ Match type: Expertise / Availability / Manual Override
- ✅ Match confidence score (0-100)
- ✅ Overload flags (highlighted in red)

---

## 📂 Project Structure

```
smartload/
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php
│   │   ├── FileUploadController.php
│   │   ├── AssignmentController.php
│   │   ├── ReportController.php
│   │   └── SettingsController.php
│   ├── Models/
│   │   ├── Teacher.php
│   │   ├── Subject.php
│   │   ├── Assignment.php
│   │   └── AuditLog.php
│   └── Services/
│       ├── AIAssignmentService.php    ← Core AI logic
│       ├── CsvParserService.php       ← CSV import
│       └── ReportGeneratorService.php ← Export engine
├── database/
│   ├── migrations/
│   └── database.sqlite               ← Auto-created
├── resources/views/
│   ├── layouts/app.blade.php         ← Main layout
│   ├── dashboard.blade.php
│   ├── upload.blade.php
│   ├── validation.blade.php
│   ├── assignment.blade.php
│   ├── reports.blade.php
│   └── settings.blade.php
├── routes/web.php
└── storage/app/samples/              ← Sample CSVs
```

---

## 🔐 Security Notes

- All form submissions use Laravel CSRF protection
- All destructive actions require confirmation dialogs
- Manual overrides are logged with full audit trail
- API key stored in `.env` (never committed to git)

---

## 🏆 Hackathon Checklist

- [x] Input: CSV files for teachers & subjects
- [x] AI matching: expertise first, then availability
- [x] Overload detection & flagging
- [x] Manual override with rationale logging
- [x] Load Assignment Report output
- [x] CSV export
- [x] HTML/PDF export
- [x] Full audit trail
- [x] Complete dashboard
- [x] <5 min generation time ✓

---

**Built for GRC Scheduling Hackathon 2026** 🏅
