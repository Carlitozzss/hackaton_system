@extends('layouts.app')

@section('title', 'Load Assignment Report')
@section('page-title', 'Load Assignment Report')
@section('page-subtitle', '{{ $academicYear }} · {{ $semester }}')

@section('content')
<div class="p-8">

    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('reports') }}" class="p-2 rounded-xl border border-gray-200 hover:bg-gray-50 text-gray-500">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <span class="text-sm text-gray-500">Back to Reports</span>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('reports.export.csv') }}"
               class="flex items-center gap-2 px-4 py-2.5 border border-gray-200 rounded-xl text-sm font-medium hover:bg-gray-50 transition-colors">
                <i data-lucide="download" class="w-4 h-4"></i> Download CSV
            </a>
            <a href="{{ route('reports.export.html') }}"
               class="flex items-center gap-2 px-4 py-2.5 bg-primary-500 text-white rounded-xl text-sm font-medium hover:bg-primary-600 transition-colors">
                <i data-lucide="printer" class="w-4 h-4"></i> Export PDF/HTML
            </a>
        </div>
    </div>

    @if(empty($loadSummary) || count(array_filter($loadSummary, fn($t) => !empty($t['assignments']))) === 0)
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-16 text-center">
        <i data-lucide="file-search" class="w-12 h-12 text-gray-200 mx-auto mb-3"></i>
        <h3 class="text-gray-600 font-semibold">No Assignment Data</h3>
        <p class="text-sm text-gray-400 mt-1">Run the AI assignment engine to generate report data.</p>
        <a href="{{ route('assignment') }}" class="mt-4 inline-flex items-center gap-2 text-primary-500 font-medium text-sm hover:underline">
            <i data-lucide="zap" class="w-4 h-4"></i> Go to Assignment →
        </a>
    </div>
    @else

    @foreach($loadSummary as $item)
    @if(!empty($item['assignments']))
    @php
        $teacher = $item['teacher'];
        $pct = $item['load_percentage'];
        $barColor = $pct >= 90 ? 'bg-red-500' : ($pct >= 75 ? 'bg-yellow-500' : 'bg-green-500');
        $textColor = $pct >= 90 ? 'text-red-600' : ($pct >= 75 ? 'text-yellow-600' : 'text-green-600');
    @endphp

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-5">
        <div class="bg-primary-500 px-6 py-4 flex items-center justify-between">
            <div>
                <div class="text-white font-semibold text-base">{{ $teacher->name }}</div>
                <div class="text-white/70 text-sm">{{ $teacher->employee_id }} · {{ $teacher->department ?? 'N/A' }}</div>
                @if(!empty($teacher->expertise))
                <div class="flex flex-wrap gap-1.5 mt-2">
                    @foreach(array_slice($teacher->expertise, 0, 5) as $exp)
                    <span class="bg-white/20 text-white/90 text-xs px-2 py-0.5 rounded-md">{{ $exp }}</span>
                    @endforeach
                </div>
                @endif
            </div>
            <div class="text-right">
                <div class="text-white font-bold text-2xl">{{ $item['total_units'] }}<span class="text-white/60 text-base font-normal">/{{ $teacher->max_units }}</span></div>
                <div class="text-white/70 text-xs">teaching units</div>
                <div class="mt-2 w-32 bg-white/20 rounded-full h-2">
                    <div class="{{ $barColor }} h-2 rounded-full" style="width: {{ min(100, $pct) }}%"></div>
                </div>
                <div class="{{ $textColor }} bg-white text-xs font-bold px-2.5 py-0.5 rounded-full mt-1.5 inline-block">
                    {{ $pct }}% Load
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="text-left py-3 px-5 font-medium text-gray-500">Subject</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-500">Code</th>
                        <th class="text-center py-3 px-4 font-medium text-gray-500">Units</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-500">Match Type</th>
                        <th class="text-center py-3 px-4 font-medium text-gray-500">Score</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-500">Status</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-500">Rationale</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($item['assignments'] as $a)
                    <tr class="{{ $a->is_overload ? 'bg-red-50/40' : '' }}">
                        <td class="py-3 px-5 font-medium text-gray-800">{{ $a->subject->name ?? 'N/A' }}</td>
                        <td class="py-3 px-4 font-mono text-gray-500 text-xs">{{ $a->subject->code ?? '' }}</td>
                        <td class="py-3 px-4 text-center font-semibold text-gray-700">{{ $a->units }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 rounded-md text-xs font-semibold
                                {{ $a->match_type === 'expertise' ? 'badge-expertise' :
                                   ($a->match_type === 'manual_override' ? 'badge-manual' : 'badge-availability') }}">
                                {{ $a->match_type_label }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <span class="font-mono text-xs font-bold
                                {{ $a->match_score >= 80 ? 'text-green-600' : ($a->match_score >= 60 ? 'text-yellow-600' : 'text-red-500') }}">
                                {{ $a->match_score }}/100
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                {{ $a->status === 'approved' ? 'bg-green-100 text-green-700' :
                                   ($a->status === 'flagged' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                {{ strtoupper($a->status) }}
                            </span>
                            @if($a->is_overload)
                            <div class="text-xs text-red-500 font-semibold mt-0.5">⚠ OVERLOAD</div>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-xs text-gray-500 max-w-xs">
                            <div class="line-clamp-2 leading-relaxed">{{ $a->rationale ?? '—' }}</div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
    @endforeach
    @endif

</div>
@endsection
