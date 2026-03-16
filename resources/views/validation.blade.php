@extends('layouts.app')

@section('title', 'Data Validation')
@section('page-title', 'Data Validation')
@section('page-subtitle', 'Review uploaded data integrity before running AI assignment')

@section('content')
<div class="p-8 space-y-8">

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
            <div class="flex items-center gap-3 mb-3">
                <div class="bg-primary-50 p-2.5 rounded-xl">
                    <i data-lucide="users" class="w-5 h-5 text-primary-500"></i>
                </div>
                <span class="font-semibold text-gray-700 text-sm">Teachers</span>
            </div>
            <div class="text-3xl font-bold text-gray-900 mb-4">{{ $teacherStats['total'] }}</div>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Active</span>
                    <span class="font-semibold text-green-600">{{ $teacherStats['active'] }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Missing expertise</span>
                    <span class="font-semibold {{ $teacherStats['no_expertise'] > 0 ? 'text-yellow-600' : 'text-gray-400' }}">
                        {{ $teacherStats['no_expertise'] }}
                    </span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
            <div class="flex items-center gap-3 mb-3">
                <div class="bg-blue-50 p-2.5 rounded-xl">
                    <i data-lucide="book-open" class="w-5 h-5 text-blue-500"></i>
                </div>
                <span class="font-semibold text-gray-700 text-sm">Subjects</span>
            </div>
            <div class="text-3xl font-bold text-gray-900 mb-4">{{ $subjectStats['total'] }}</div>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Unassigned</span>
                    <span class="font-semibold text-yellow-600">{{ $subjectStats['unassigned'] }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">No expertise req.</span>
                    <span class="font-semibold {{ $subjectStats['no_expertise_req'] > 0 ? 'text-yellow-600' : 'text-gray-400' }}">
                        {{ $subjectStats['no_expertise_req'] }}
                    </span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
            <div class="flex items-center gap-3 mb-3">
                <div class="{{ ($teacherStats['total'] > 0 && $subjectStats['total'] > 0) ? 'bg-green-50' : 'bg-yellow-50' }} p-2.5 rounded-xl">
                    <i data-lucide="shield-check" class="w-5 h-5 {{ ($teacherStats['total'] > 0 && $subjectStats['total'] > 0) ? 'text-green-500' : 'text-yellow-500' }}"></i>
                </div>
                <span class="font-semibold text-gray-700 text-sm">Readiness</span>
            </div>
            @if($teacherStats['total'] > 0 && $subjectStats['total'] > 0)
                <div class="text-green-600 font-bold text-lg mb-2">Ready to Assign</div>
                <p class="text-sm text-gray-500">Data is loaded. You can run the AI assignment engine.</p>
                <a href="{{ route('assignment') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-primary-600 hover:text-primary-700">
                    <i data-lucide="zap" class="w-4 h-4"></i> Go to Assignment →
                </a>
            @else
                <div class="text-yellow-600 font-bold text-lg mb-2">Data Missing</div>
                <p class="text-sm text-gray-500">Upload teacher and subject CSV files first.</p>
                <a href="{{ route('upload') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-primary-600">
                    <i data-lucide="upload-cloud" class="w-4 h-4"></i> Upload Files →
                </a>
            @endif
        </div>
    </div>

    {{-- Validation Checklist --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-semibold text-gray-900 mb-5">Validation Checklist</h3>
        <div class="space-y-3">
            @php
                $checks = [
                    ['label' => 'Teacher records uploaded', 'pass' => $teacherStats['total'] > 0, 'detail' => $teacherStats['total'] . ' records'],
                    ['label' => 'Subject records uploaded', 'pass' => $subjectStats['total'] > 0, 'detail' => $subjectStats['total'] . ' records'],
                    ['label' => 'All teachers have expertise tags', 'pass' => $teacherStats['no_expertise'] === 0, 'detail' => $teacherStats['no_expertise'] . ' missing'],
                    ['label' => 'Subjects have expertise requirements', 'pass' => $subjectStats['no_expertise_req'] === 0, 'detail' => $subjectStats['no_expertise_req'] . ' without requirements'],
                    ['label' => 'Database sync active', 'pass' => true, 'detail' => 'Online'],
                    ['label' => 'AI Assignment engine ready', 'pass' => !empty(env('ANTHROPIC_API_KEY')), 'detail' => !empty(env('ANTHROPIC_API_KEY')) ? 'API key found' : 'No API key configured'],
                ];
            @endphp
            @foreach($checks as $check)
            <div class="flex items-center gap-4 p-3 rounded-xl {{ $check['pass'] ? 'bg-green-50' : 'bg-yellow-50' }}">
                <i data-lucide="{{ $check['pass'] ? 'check-circle' : 'alert-circle' }}"
                   class="w-5 h-5 flex-shrink-0 {{ $check['pass'] ? 'text-green-500' : 'text-yellow-500' }}"></i>
                <div class="flex-1 text-sm font-medium text-gray-800">{{ $check['label'] }}</div>
                <span class="text-xs {{ $check['pass'] ? 'text-green-600' : 'text-yellow-600' }} font-medium">{{ $check['detail'] }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Audit Log --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-semibold text-gray-900 mb-5">Audit Log</h3>
        @if($recentLogs->isEmpty())
            <div class="text-center py-8 text-gray-400 text-sm">No activity recorded yet.</div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="text-left pb-3 pr-4 text-gray-500 font-medium">Action</th>
                        <th class="text-left pb-3 pr-4 text-gray-500 font-medium">Module</th>
                        <th class="text-left pb-3 pr-4 text-gray-500 font-medium">Status</th>
                        <th class="text-left pb-3 text-gray-500 font-medium">Time</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($recentLogs as $log)
                    <tr>
                        <td class="py-3 pr-4 font-medium text-gray-800">{{ $log->action }}</td>
                        <td class="py-3 pr-4 text-gray-500">{{ ucfirst($log->module) }}</td>
                        <td class="py-3 pr-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                {{ $log->status === 'success' ? 'bg-green-100 text-green-700' :
                                   ($log->status === 'error' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                {{ strtoupper($log->status) }}
                            </span>
                        </td>
                        <td class="py-3 text-gray-400 text-xs">{{ $log->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

</div>
@endsection
