@extends('layouts.app')

@section('title', 'Reports')
@section('page-title', 'Reports & Export')
@section('page-subtitle', 'Generate and download load assignment reports')

@section('content')
<div class="p-8 space-y-8">

    {{-- Summary --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
        @php $cards = [
            ['label' => 'Total Assignments', 'value' => $assignmentSummary['total'],    'color' => 'text-gray-600',   'bg' => 'bg-gray-100',   'icon' => 'layers'],
            ['label' => 'Approved',           'value' => $assignmentSummary['approved'], 'color' => 'text-green-600',  'bg' => 'bg-green-100',  'icon' => 'check-circle'],
            ['label' => 'Flagged',            'value' => $assignmentSummary['flagged'],  'color' => 'text-red-600',    'bg' => 'bg-red-100',    'icon' => 'alert-triangle'],
            ['label' => 'Reports Generated',  'value' => $reportStats['total_generated'],'color' => 'text-primary-600','bg' => 'bg-primary-100','icon' => 'file-text'],
        ]; @endphp
        @foreach($cards as $c)
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="{{ $c['bg'] }} p-2.5 rounded-xl w-fit mb-3">
                <i data-lucide="{{ $c['icon'] }}" class="w-5 h-5 {{ $c['color'] }}"></i>@extends('layouts.app')

@section('title', 'Reports')
@section('page-title', 'Reports & Export')
@section('page-subtitle', 'Generate and download load assignment reports — all faculty or individual')

@section('content')
<div class="p-8 space-y-8">

    {{-- Summary Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
        @php $cards = [
            ['label' => 'Total Assignments', 'value' => $assignmentSummary['total'],    'color' => 'text-gray-600',   'bg' => 'bg-gray-100',   'icon' => 'layers'],
            ['label' => 'Approved',           'value' => $assignmentSummary['approved'], 'color' => 'text-green-600',  'bg' => 'bg-green-100',  'icon' => 'check-circle'],
            ['label' => 'Flagged',            'value' => $assignmentSummary['flagged'],  'color' => 'text-red-600',    'bg' => 'bg-red-100',    'icon' => 'alert-triangle'],
            ['label' => 'Reports Generated',  'value' => $reportStats['total_generated'],'color' => 'text-primary-600','bg' => 'bg-primary-100','icon' => 'file-text'],
        ]; @endphp
        @foreach($cards as $c)
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="{{ $c['bg'] }} p-2.5 rounded-xl w-fit mb-3">
                <i data-lucide="{{ $c['icon'] }}" class="w-5 h-5 {{ $c['color'] }}"></i>
            </div>
            <div class="text-2xl font-bold text-gray-900">{{ $c['value'] }}</div>
            <div class="text-xs text-gray-500 mt-0.5">{{ $c['label'] }}</div>
        </div>
        @endforeach
    </div>

    {{-- Export All Faculty --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center gap-2 mb-2">
            <i data-lucide="users" class="w-5 h-5 text-primary-500"></i>
            <h3 class="font-semibold text-gray-900">Export All Faculty Report</h3>
        </div>
        <p class="text-sm text-gray-500 mb-5">Download a complete report covering all teachers, subjects, units, schedule slots, and overload flags.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('reports.export.csv') }}"
               class="flex items-center gap-4 p-5 border-2 border-dashed border-gray-200 rounded-2xl hover:border-green-400 hover:bg-green-50 transition-all group">
                <div class="bg-green-100 group-hover:bg-green-500 p-3 rounded-xl transition-colors">
                    <i data-lucide="table" class="w-6 h-6 text-green-600 group-hover:text-white transition-colors"></i>
                </div>
                <div>
                    <div class="font-semibold text-gray-900">Export as CSV</div>
                    <div class="text-xs text-gray-400 mt-0.5">All faculty · Excel-compatible</div>
                </div>
            </a>

            <a href="{{ route('reports.export.html') }}"
               class="flex items-center gap-4 p-5 border-2 border-dashed border-gray-200 rounded-2xl hover:border-primary-400 hover:bg-primary-50 transition-all group">
                <div class="bg-primary-100 group-hover:bg-primary-500 p-3 rounded-xl transition-colors">
                    <i data-lucide="file-text" class="w-6 h-6 text-primary-600 group-hover:text-white transition-colors"></i>
                </div>
                <div>
                    <div class="font-semibold text-gray-900">Export as HTML</div>
                    <div class="text-xs text-gray-400 mt-0.5">All faculty · Print-ready PDF</div>
                </div>
            </a>

            <a href="{{ route('reports.view') }}"
               class="flex items-center gap-4 p-5 border-2 border-dashed border-gray-200 rounded-2xl hover:border-blue-400 hover:bg-blue-50 transition-all group">
                <div class="bg-blue-100 group-hover:bg-blue-500 p-3 rounded-xl transition-colors">
                    <i data-lucide="eye" class="w-6 h-6 text-blue-600 group-hover:text-white transition-colors"></i>
                </div>
                <div>
                    <div class="font-semibold text-gray-900">Preview Report</div>
                    <div class="text-xs text-gray-400 mt-0.5">View in browser</div>
                </div>
            </a>
        </div>
    </div>

    {{-- Export Single Professor --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center gap-2 mb-2">
            <i data-lucide="user" class="w-5 h-5 text-primary-500"></i>
            <h3 class="font-semibold text-gray-900">Export Individual Professor Report</h3>
        </div>
        <p class="text-sm text-gray-500 mb-5">
            Select a professor to download their personal load assignment report — includes subjects, schedule slots, expertise, and overload status.
        </p>

        @if($teachers->isEmpty())
        <div class="text-center py-8 text-gray-400 text-sm">
            <i data-lucide="users" class="w-8 h-8 mx-auto mb-2 opacity-30"></i>
            No faculty data available. Upload a professors CSV first.
        </div>
        @else
        <div class="space-y-3">
            @foreach($teachers as $t)
            @php
                $total     = $t->total_assigned_units;
                $max       = $t->max_units;
                $pct       = $t->load_percentage;
                $textColor = $pct >= 90 ? 'text-red-600' : ($pct >= 75 ? 'text-yellow-600' : 'text-green-600');
                $barColor  = $pct >= 90 ? 'bg-red-500' : ($pct >= 75 ? 'bg-yellow-500' : 'bg-green-500');
                $subCount  = $t->activeAssignments()->count();
            @endphp
            <div class="flex items-center gap-4 p-4 rounded-xl border border-gray-100 bg-gray-50 hover:bg-gray-100 transition-colors">

                {{-- Avatar --}}
                <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center flex-shrink-0">
                    <span class="text-xs font-bold text-primary-600">
                        {{ collect(explode(' ', $t->name))->map(fn($w) => strtoupper(substr($w,0,1)))->take(2)->join('') }}
                    </span>
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-sm font-semibold text-gray-800">{{ $t->name }}</span>
                        <span class="text-xs text-gray-400">{{ $t->employee_id }}</span>
                        @if($pct >= 90)
                        <span class="text-xs bg-red-100 text-red-600 px-2 py-0.5 rounded-full font-medium">Overload</span>
                        @endif
                    </div>
                    <div class="text-xs text-gray-400 mt-0.5">{{ $t->department }} · {{ $subCount }} subject{{ $subCount !== 1 ? 's' : '' }}</div>
                    <div class="flex items-center gap-2 mt-1.5">
                        <div class="w-24 bg-gray-200 rounded-full h-1.5">
                            <div class="{{ $barColor }} h-1.5 rounded-full" style="width:{{ min(100,$pct) }}%"></div>
                        </div>
                        <span class="text-xs {{ $textColor }} font-semibold">{{ $total }}/{{ $max }} units ({{ $pct }}%)</span>
                    </div>
                </div>

                {{-- Export Buttons --}}
                <div class="flex items-center gap-2 flex-shrink-0">
                    <a href="{{ route('reports.export.single.csv', $t) }}"
                       class="flex items-center gap-1.5 px-3 py-2 bg-green-50 text-green-700 border border-green-200 rounded-xl text-xs font-semibold hover:bg-green-100 transition-colors"
                       title="Download CSV for {{ $t->name }}">
                        <i data-lucide="download" class="w-3.5 h-3.5"></i> CSV
                    </a>
                    <a href="{{ route('reports.export.single.html', $t) }}"
                       class="flex items-center gap-1.5 px-3 py-2 bg-primary-50 text-primary-700 border border-primary-200 rounded-xl text-xs font-semibold hover:bg-primary-100 transition-colors"
                       title="Download HTML for {{ $t->name }}">
                        <i data-lucide="file-text" class="w-3.5 h-3.5"></i> HTML
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Report History --}}
    @if($reports->isNotEmpty())
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-semibold text-gray-900 mb-5">Export History</h3>
        <div class="space-y-3">
            @foreach($reports as $log)
            <div class="flex items-center gap-4 p-3 rounded-xl bg-gray-50">
                <i data-lucide="file-text" class="w-4 h-4 text-primary-400 flex-shrink-0"></i>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium text-gray-800">{{ $log->action }}</div>
                    <div class="text-xs text-gray-400">{{ $log->description }}</div>
                </div>
                <div class="text-xs text-gray-400 flex-shrink-0">{{ $log->created_at->diffForHumans() }}</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection
            <div class="text-2xl font-bold text-gray-900">{{ $c['value'] }}</div>
            <div class="text-xs text-gray-500 mt-0.5">{{ $c['label'] }}</div>
        </div>
        @endforeach
    </div>

    {{-- Export Panel --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-semibold text-gray-900 mb-2">Generate Load Assignment Report</h3>
        <p class="text-sm text-gray-500 mb-6">Export a complete report with teacher names, assigned subjects, total units, match rationale, and overload flags.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="{{ route('reports.export.csv') }}"
               class="flex items-center gap-4 p-5 border-2 border-dashed border-gray-200 rounded-2xl hover:border-green-400 hover:bg-green-50 transition-all group">
                <div class="bg-green-100 group-hover:bg-green-500 p-3 rounded-xl transition-colors">
                    <i data-lucide="table" class="w-6 h-6 text-green-600 group-hover:text-white transition-colors"></i>
                </div>
                <div>
                    <div class="font-semibold text-gray-900">Export as CSV</div>
                    <div class="text-sm text-gray-500 mt-0.5">Excel-compatible spreadsheet format</div>
                    <div class="text-xs text-green-600 font-medium mt-1 flex items-center gap-1">
                        <i data-lucide="download" class="w-3 h-3"></i> Download CSV
                    </div>
                </div>
            </a>

            <a href="{{ route('reports.export.html') }}"
               class="flex items-center gap-4 p-5 border-2 border-dashed border-gray-200 rounded-2xl hover:border-primary-400 hover:bg-primary-50 transition-all group">
                <div class="bg-primary-100 group-hover:bg-primary-500 p-3 rounded-xl transition-colors">
                    <i data-lucide="file-text" class="w-6 h-6 text-primary-600 group-hover:text-white transition-colors"></i>
                </div>
                <div>
                    <div class="font-semibold text-gray-900">Export as HTML/PDF</div>
                    <div class="text-sm text-gray-500 mt-0.5">Print-ready formatted report</div>
                    <div class="text-xs text-primary-600 font-medium mt-1 flex items-center gap-1">
                        <i data-lucide="download" class="w-3 h-3"></i> Download HTML
                    </div>
                </div>
            </a>

            <a href="{{ route('reports.view') }}"
               class="flex items-center gap-4 p-5 border-2 border-dashed border-gray-200 rounded-2xl hover:border-blue-400 hover:bg-blue-50 transition-all group md:col-span-2">
                <div class="bg-blue-100 group-hover:bg-blue-500 p-3 rounded-xl transition-colors">
                    <i data-lucide="eye" class="w-6 h-6 text-blue-600 group-hover:text-white transition-colors"></i>
                </div>
                <div>
                    <div class="font-semibold text-gray-900">View Report In Browser</div>
                    <div class="text-sm text-gray-500 mt-0.5">Preview full load assignment report with all teacher-subject details</div>
                    <div class="text-xs text-blue-600 font-medium mt-1 flex items-center gap-1">
                        <i data-lucide="external-link" class="w-3 h-3"></i> Open Report
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- Report Log --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-semibold text-gray-900 mb-5">Report History</h3>
        @if($reports->isEmpty())
        <div class="text-center py-10 text-gray-400 text-sm">
            <i data-lucide="file-text" class="w-10 h-10 mx-auto mb-2 opacity-30"></i>
            No reports generated yet.
        </div>
        @else
        <div class="space-y-3">
            @foreach($reports as $log)
            <div class="flex items-center gap-4 p-3 rounded-xl bg-gray-50">
                <i data-lucide="file-text" class="w-5 h-5 text-primary-400 flex-shrink-0"></i>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium text-gray-800">{{ $log->action }}</div>
                    <div class="text-xs text-gray-400">{{ $log->description }}</div>
                </div>
                <div class="text-xs text-gray-400 flex-shrink-0">{{ $log->created_at->diffForHumans() }}</div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

</div>
@endsection
