@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')
@section('page-subtitle', 'Welcome to SmartLoad — AI-powered faculty load assignment')

@section('content')
<div class="p-8 space-y-8">

    {{-- Stats Grid — 3 cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        {{-- Total Faculty --}}
        <button onclick="openModal('modal-faculty')"
                class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md hover:border-primary-200 hover:bg-primary-50/30 transition-all text-left group">
            <div class="flex items-start justify-between mb-4">
                <div class="bg-primary-50 group-hover:bg-primary-100 p-2.5 rounded-xl transition-colors">
                    <i data-lucide="users" class="w-5 h-5 text-primary-500"></i>
                </div>
                <i data-lucide="arrow-up-right" class="w-4 h-4 text-gray-300 group-hover:text-primary-400 transition-colors"></i>
            </div>
            <div class="text-3xl font-bold text-gray-900 mb-1">{{ $stats['total_teachers'] }}</div>
            <div class="text-sm text-gray-500">Total Faculty</div>
            <div class="text-xs text-primary-500 mt-1 opacity-0 group-hover:opacity-100 transition-opacity">Click to view all professors →</div>
        </button>

        {{-- Subjects (merged: total + assigned in one card) --}}
        <button onclick="openModal('modal-subjects')"
                class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md hover:border-blue-200 hover:bg-blue-50/30 transition-all text-left group">
            <div class="flex items-start justify-between mb-4">
                <div class="bg-blue-50 group-hover:bg-blue-100 p-2.5 rounded-xl transition-colors">
                    <i data-lucide="book-open" class="w-5 h-5 text-blue-600"></i>
                </div>
                <i data-lucide="arrow-up-right" class="w-4 h-4 text-gray-300 group-hover:text-blue-400 transition-colors"></i>
            </div>
            <div class="text-3xl font-bold text-gray-900 mb-1">{{ $stats['total_subjects'] }}</div>
            <div class="text-sm text-gray-500">Subjects</div>
            {{-- Mini assigned/unassigned breakdown --}}
            <div class="flex items-center gap-3 mt-3">
                <span class="flex items-center gap-1 text-xs text-green-600 font-medium">
                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                    {{ $stats['assigned_subjects'] }} assigned
                </span>
                <span class="flex items-center gap-1 text-xs text-yellow-600 font-medium">
                    <span class="w-2 h-2 rounded-full bg-yellow-400"></span>
                    {{ $stats['unassigned_subjects'] }} remaining
                </span>
            </div>
            <div class="text-xs text-blue-500 mt-1 opacity-0 group-hover:opacity-100 transition-opacity">Click to view all subjects →</div>
        </button>

        {{-- Flagged --}}
        <button onclick="openModal('modal-flagged')"
                class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md hover:border-red-200 hover:bg-red-50/30 transition-all text-left group">
            <div class="flex items-start justify-between mb-4">
                <div class="bg-red-50 group-hover:bg-red-100 p-2.5 rounded-xl transition-colors">
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-red-600"></i>
                </div>
                <i data-lucide="arrow-up-right" class="w-4 h-4 text-gray-300 group-hover:text-red-400 transition-colors"></i>
            </div>
            <div class="text-3xl font-bold text-gray-900 mb-1">{{ $stats['flagged_assignments'] }}</div>
            <div class="text-sm text-gray-500">Flagged / Overloads</div>
            <div class="text-xs text-red-500 mt-1 opacity-0 group-hover:opacity-100 transition-opacity">Click to review →</div>
        </button>
    </div>

    {{-- Assignment Progress --}}
    @if($stats['total_subjects'] > 0)
    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-900">Assignment Progress</h3>
            <span class="text-sm font-semibold {{ $stats['assignment_rate'] == 100 ? 'text-green-600' : 'text-primary-500' }}">
                {{ $stats['assignment_rate'] }}% Complete
            </span>
        </div>
        <div class="w-full bg-gray-100 rounded-full h-3 overflow-hidden">
            <div class="h-3 rounded-full bg-gradient-to-r from-primary-500 to-primary-400 transition-all duration-700"
                 style="width: {{ $stats['assignment_rate'] }}%"></div>
        </div>
        <div class="flex justify-between text-xs text-gray-400 mt-2">
            <span>{{ $stats['assigned_subjects'] }} assigned</span>
            <span>{{ $stats['unassigned_subjects'] }} remaining</span>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Quick Actions --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
            <h3 class="font-semibold text-gray-900 mb-5">Quick Actions</h3>
            <div class="space-y-3">
                <a href="{{ route('upload') }}"
                   class="flex items-center gap-4 p-4 rounded-xl border border-gray-100 hover:border-primary-200 hover:bg-primary-50 transition-all group">
                    <div class="bg-primary-100 p-2.5 rounded-xl group-hover:bg-primary-500 transition-colors">
                        <i data-lucide="upload-cloud" class="w-5 h-5 text-primary-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-gray-800">Upload CSV Files</div>
                        <div class="text-xs text-gray-500">Import teacher & subject data</div>
                    </div>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-gray-400 ml-auto"></i>
                </a>
                <a href="{{ route('assignment') }}"
                   class="flex items-center gap-4 p-4 rounded-xl border border-gray-100 hover:border-blue-200 hover:bg-blue-50 transition-all group">
                    <div class="bg-blue-100 p-2.5 rounded-xl group-hover:bg-blue-500 transition-colors">
                        <i data-lucide="zap" class="w-5 h-5 text-blue-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-gray-800">Run AI Assignment</div>
                        <div class="text-xs text-gray-500">Auto-match teachers to subjects</div>
                    </div>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-gray-400 ml-auto"></i>
                </a>
                <a href="{{ route('reports.export.csv') }}"
                   class="flex items-center gap-4 p-4 rounded-xl border border-gray-100 hover:border-green-200 hover:bg-green-50 transition-all group">
                    <div class="bg-green-100 p-2.5 rounded-xl group-hover:bg-green-500 transition-colors">
                        <i data-lucide="download" class="w-5 h-5 text-green-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-gray-800">Export Report (CSV)</div>
                        <div class="text-xs text-gray-500">Download load assignment report</div>
                    </div>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-gray-400 ml-auto"></i>
                </a>
            </div>
        </div>

        {{-- Recent Activity --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
            <h3 class="font-semibold text-gray-900 mb-5">Recent Activity</h3>
            @if($recentActivity->isEmpty())
                <div class="text-center py-8 text-gray-400 text-sm">
                    <i data-lucide="activity" class="w-8 h-8 mx-auto mb-2 opacity-40"></i>
                    No activity yet. Upload files to get started.
                </div>
            @else
                <div class="space-y-3">
                    @foreach($recentActivity as $log)
                    <div class="flex items-start gap-3 pb-3 border-b border-gray-50 last:border-0">
                        <div class="w-2 h-2 rounded-full mt-1.5 flex-shrink-0
                            {{ $log->status === 'success' ? 'bg-green-400' : ($log->status === 'error' ? 'bg-red-400' : 'bg-yellow-400') }}"></div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm text-gray-800 truncate">{{ $log->action }}</div>
                            <div class="text-xs text-gray-400">{{ $log->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- System Status --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
            <h3 class="font-semibold text-gray-900 mb-5">System Status</h3>
            <div class="space-y-3">
                @foreach($systemStatus as $sys)
                <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                    <span class="text-sm text-gray-700">{{ $sys['name'] }}</span>
                    <span class="flex items-center gap-1.5 text-xs font-medium text-green-700 bg-green-50 px-3 py-1 rounded-full">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>Active
                    </span>
                </div>
                @endforeach
            </div>
        </div>

        @if($overloadedTeachers->isNotEmpty())
        <div class="bg-white rounded-2xl border border-red-100 p-6 shadow-sm">
            <div class="flex items-center gap-2 mb-5">
                <i data-lucide="alert-triangle" class="w-5 h-5 text-red-500"></i>
                <h3 class="font-semibold text-gray-900">Overload Warnings</h3>
            </div>
            <div class="space-y-3">
                @foreach($overloadedTeachers->take(5) as $teacher)
                <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                    <div>
                        <div class="text-sm font-medium text-gray-800">{{ $teacher->name }}</div>
                        <div class="text-xs text-gray-400">{{ $teacher->total_assigned_units }} / {{ $teacher->max_units }} units</div>
                    </div>
                    <span class="text-xs font-semibold text-red-600 bg-red-50 px-3 py-1 rounded-full">
                        {{ $teacher->load_percentage }}%
                    </span>
                </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
            <div class="flex items-center gap-2 mb-5">
                <i data-lucide="check-circle" class="w-5 h-5 text-green-500"></i>
                <h3 class="font-semibold text-gray-900">Load Status</h3>
            </div>
            <div class="text-center py-6 text-gray-400 text-sm">
                <i data-lucide="shield-check" class="w-10 h-10 mx-auto mb-2 text-green-400"></i>
                <p>No overload conditions detected.</p>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- ===================================================
     MODALS
     =================================================== --}}

@php
    $dayColors = [
        'mon'=>'bg-blue-500','tue'=>'bg-violet-500','wed'=>'bg-emerald-500',
        'thu'=>'bg-fuchsia-500','fri'=>'bg-rose-500','sat'=>'bg-orange-500','sun'=>'bg-red-600',
    ];
@endphp

{{-- MODAL: Total Faculty --}}
<div id="modal-faculty" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center p-4" onclick="closeOnBackdrop(event,'modal-faculty')">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[85vh] flex flex-col">
        <div class="flex items-center justify-between p-6 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="bg-primary-50 p-2 rounded-xl"><i data-lucide="users" class="w-5 h-5 text-primary-500"></i></div>
                <div>
                    <h3 class="font-semibold text-gray-900">All Faculty</h3>
                    <p class="text-xs text-gray-400">{{ $stats['total_teachers'] }} active professors</p>
                </div>
            </div>
            <button onclick="closeModal('modal-faculty')" class="p-2 rounded-xl hover:bg-gray-100 text-gray-400"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <div class="overflow-y-auto p-6 space-y-3">
            @forelse($teachers as $t)
            @php
                $pct      = $t->load_percentage;
                $barColor = $pct >= 90 ? 'bg-red-500' : ($pct >= 75 ? 'bg-yellow-500' : 'bg-green-500');
                $txtColor = $pct >= 90 ? 'text-red-600' : ($pct >= 75 ? 'text-yellow-600' : 'text-green-600');

                // Parse availability
                $avail = $t->availability ?? [];
                $grouped = [];
                foreach ($avail as $slot) {
                    $slot = trim($slot);
                    if (str_contains($slot, ':')) {
                        $cp  = strpos($slot, ':');
                        $d   = strtolower(trim(substr($slot, 0, $cp)));
                        $tm  = trim(substr($slot, $cp + 1));
                        $grouped[$d][] = $tm;
                    }
                }
            @endphp
            <div class="p-4 rounded-xl border border-gray-100 bg-gray-50">
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-primary-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-xs font-bold text-primary-600">
                                {{ collect(explode(' ', $t->name))->map(fn($w)=>strtoupper(substr($w,0,1)))->take(2)->join('') }}
                            </span>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-900 text-sm">{{ $t->name }}</div>
                            <div class="text-xs text-gray-400">{{ $t->employee_id }} · {{ $t->department }}</div>
                        </div>
                    </div>
                    <span class="text-xs font-bold {{ $txtColor }} flex-shrink-0">{{ $pct }}% load</span>
                </div>
                {{-- Load bar --}}
                <div class="w-full bg-gray-200 rounded-full h-1.5 mb-2">
                    <div class="{{ $barColor }} h-1.5 rounded-full" style="width:{{ min(100,$pct) }}%"></div>
                </div>
                <div class="flex items-center justify-between text-xs mb-2">
                    <span class="{{ $txtColor }} font-medium">{{ $t->total_assigned_units }}/{{ $t->max_units }} units</span>
                    <span class="text-gray-400">{{ $t->activeAssignments()->count() }} subject(s)</span>
                </div>
                {{-- Expertise --}}
                @if(!empty($t->expertise))
                <div class="flex flex-wrap gap-1 mb-2">
                    @foreach(array_slice($t->expertise, 0, 5) as $exp)
                    <span class="text-xs bg-primary-50 text-primary-600 border border-primary-100 px-2 py-0.5 rounded-md">{{ $exp }}</span>
                    @endforeach
                </div>
                @endif
                {{-- Availability --}}
                @if(!empty($grouped))
                <div class="flex flex-wrap gap-1.5 mt-1">
                    @foreach($grouped as $day => $times)
                    @php $dc = $dayColors[$day] ?? 'bg-indigo-500'; @endphp
                    <div class="flex items-center gap-1">
                        <span class="{{ $dc }} text-white text-xs font-bold px-1.5 py-0.5 rounded leading-4">{{ ucfirst($day) }}</span>
                        @foreach($times as $tm)
                        <span class="text-xs bg-white border border-gray-200 text-gray-500 px-1.5 py-0.5 rounded leading-4">{{ $tm }}</span>
                        @endforeach
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
            @empty
            <div class="text-center py-12 text-gray-400 text-sm">No faculty data yet. Upload a professors CSV first.</div>
            @endforelse
        </div>
    </div>
</div>

{{-- MODAL: Total Subjects (all) --}}
<div id="modal-subjects" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center p-4" onclick="closeOnBackdrop(event,'modal-subjects')">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[85vh] flex flex-col">
        <div class="flex items-center justify-between p-6 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="bg-blue-50 p-2 rounded-xl"><i data-lucide="book-open" class="w-5 h-5 text-blue-600"></i></div>
                <div>
                    <h3 class="font-semibold text-gray-900">All Subjects</h3>
                    <p class="text-xs text-gray-400">{{ $stats['total_subjects'] }} total · {{ $stats['assigned_subjects'] }} assigned · {{ $stats['unassigned_subjects'] }} unassigned</p>
                </div>
            </div>
            <button onclick="closeModal('modal-subjects')" class="p-2 rounded-xl hover:bg-gray-100 text-gray-400"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        {{-- Search inside modal --}}
        <div class="px-6 py-3 border-b border-gray-50">
            <div class="relative">
                <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="subject-modal-search" placeholder="Search subject name or code..."
                       oninput="filterSubjects(this.value)"
                       class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:ring-2 focus:ring-primary-300 outline-none">
            </div>
        </div>
        <div class="overflow-y-auto p-6" id="subject-modal-list">
            @include('partials.subject-list', ['subjects' => $subjects])
        </div>
    </div>
</div>

{{-- MODAL: Flagged / Overloads --}}
<div id="modal-flagged" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center p-4" onclick="closeOnBackdrop(event,'modal-flagged')">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[85vh] flex flex-col">
        <div class="flex items-center justify-between p-6 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="bg-red-50 p-2 rounded-xl"><i data-lucide="alert-triangle" class="w-5 h-5 text-red-600"></i></div>
                <div>
                    <h3 class="font-semibold text-gray-900">Flagged / Overload Assignments</h3>
                    <p class="text-xs text-gray-400">{{ $stats['flagged_assignments'] }} assignments need review</p>
                </div>
            </div>
            <button onclick="closeModal('modal-flagged')" class="p-2 rounded-xl hover:bg-gray-100 text-gray-400"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <div class="overflow-y-auto p-6 space-y-3">
            @php $flagged = \App\Models\Assignment::with(['teacher','subject'])->where('status','flagged')->orWhere('is_overload',true)->get(); @endphp
            @forelse($flagged as $a)
            <div class="p-4 rounded-xl border border-red-100 bg-red-50/50">
                <div class="flex items-start justify-between gap-2 mb-2">
                    <div>
                        <div class="font-semibold text-gray-900 text-sm">{{ $a->teacher->name ?? 'N/A' }}</div>
                        <div class="text-xs text-gray-400">{{ $a->teacher->employee_id ?? '' }}</div>
                    </div>
                    <span class="text-xs font-bold bg-red-100 text-red-700 px-2.5 py-1 rounded-full flex-shrink-0">
                        {{ $a->is_overload ? 'OVERLOAD' : 'FLAGGED' }}
                    </span>
                </div>
                <div class="flex items-center gap-2 text-sm text-gray-700">
                    <i data-lucide="book-open" class="w-4 h-4 text-gray-400"></i>
                    <span class="font-medium">{{ $a->subject->name ?? 'N/A' }}</span>
                    <span class="text-xs text-gray-400 font-mono">{{ $a->subject->code ?? '' }}</span>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">{{ $a->units }} units</span>
                </div>
                <div class="text-xs text-gray-500 mt-2 italic">{{ $a->rationale }}</div>
            </div>
            @empty
            <div class="text-center py-12 text-gray-400 text-sm">
                <i data-lucide="check-circle" class="w-10 h-10 mx-auto mb-2 text-green-400"></i>
                No flagged assignments. Everything looks good!
            </div>
            @endforelse
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function filterSubjects(query) {
    const q = query.toLowerCase();
    document.querySelectorAll('#subject-modal-list > div').forEach(card => {
        const text = card.textContent.toLowerCase();
        card.style.display = text.includes(q) ? '' : 'none';
    });
}

function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
    lucide.createIcons();
}
function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}
function closeOnBackdrop(e, id) {
    if (e.target === document.getElementById(id)) closeModal(id);
}
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        ['modal-faculty','modal-subjects','modal-flagged'].forEach(closeModal);
    }
});
</script>
@endpush