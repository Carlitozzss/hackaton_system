@extends('layouts.app')

@section('title', 'Settings')
@section('page-title', 'System Settings')
@section('page-subtitle', 'Configure academic year, AI engine, and system preferences')

@section('content')
<div class="p-8">
    <form method="POST" action="{{ route('settings.update') }}">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Academic Year --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="bg-primary-50 p-2.5 rounded-xl">
                        <i data-lucide="calendar" class="w-5 h-5 text-primary-500"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900">Academic Year Settings</h3>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1.5">Academic Year</label>
                        <input type="text" name="academic_year"
                               value="{{ $settings['academic_year']->value ?? '2025-2026' }}"
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-300 focus:border-primary-400 outline-none bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1.5">Current Semester</label>
                        <select name="semester"
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-300 focus:border-primary-400 outline-none bg-gray-50">
                            @foreach(['First Semester', 'Second Semester', 'Summer'] as $sem)
                            <option value="{{ $sem }}" {{ ($settings['semester']->value ?? '') === $sem ? 'selected' : '' }}>
                                {{ $sem }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1.5">Maximum Teaching Units (per teacher)</label>
                        <input type="number" name="max_teaching_units"
                               value="{{ $settings['max_teaching_units']->value ?? 21 }}"
                               min="1" max="40"
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-300 focus:border-primary-400 outline-none bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1.5">Overload Threshold (units)</label>
                        <input type="number" name="overload_threshold"
                               value="{{ $settings['overload_threshold']->value ?? 25 }}"
                               min="1" max="40"
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-300 focus:border-primary-400 outline-none bg-gray-50">
                    </div>
                </div>
            </div>

            {{-- AI Settings --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="bg-purple-50 p-2.5 rounded-xl">
                        <i data-lucide="brain-circuit" class="w-5 h-5 text-purple-500"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900">AI Engine Configuration</h3>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1.5">AI Model</label>
                        <select name="ai_model"
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-300 outline-none bg-gray-50">
                            <option value="claude-sonnet-4-20250514" {{ ($settings['ai_model']->value ?? '') === 'claude-sonnet-4-20250514' ? 'selected' : '' }}>
                                Claude Sonnet 4 (Recommended)
                            </option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1.5">API Key Status</label>
                        <div class="flex items-center gap-2 px-4 py-2.5 rounded-xl {{ env('ANTHROPIC_API_KEY') ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200' }}">
                            <i data-lucide="{{ env('ANTHROPIC_API_KEY') ? 'check-circle' : 'x-circle' }}"
                               class="w-4 h-4 {{ env('ANTHROPIC_API_KEY') ? 'text-green-500' : 'text-red-500' }}"></i>
                            <span class="text-sm {{ env('ANTHROPIC_API_KEY') ? 'text-green-700' : 'text-red-700' }}">
                                {{ env('ANTHROPIC_API_KEY') ? 'API Key Configured ✓' : 'No API Key Found — Add ANTHROPIC_API_KEY to .env' }}
                            </span>
                        </div>
                    </div>

                    <div class="p-4 bg-blue-50 border border-blue-100 rounded-xl">
                        <div class="text-xs font-semibold text-blue-700 mb-2">How SmartLoad AI Works:</div>
                        <ol class="text-xs text-blue-600 space-y-1 list-decimal list-inside">
                            <li>Reads all teacher expertise tags & available units</li>
                            <li>Reads all subject requirements from the database</li>
                            <li>Sends structured data to Claude AI</li>
                            <li>AI returns optimal assignments with rationale</li>
                            <li>System flags overloads for Program Chair review</li>
                        </ol>
                    </div>
                </div>
            </div>

            {{-- Notifications --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="bg-yellow-50 p-2.5 rounded-xl">
                        <i data-lucide="bell" class="w-5 h-5 text-yellow-500"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900">Notification Settings</h3>
                </div>
                <div class="space-y-4">
                    @foreach([
                        ['key' => 'notify_overload',   'label' => 'Flag Overload Warnings',      'desc' => 'Alert when a teacher exceeds unit threshold'],
                        ['key' => 'notify_conflicts',  'label' => 'Assignment Conflict Alerts',   'desc' => 'Notify on duplicate or conflicting assignments'],
                    ] as $notif)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                        <div>
                            <div class="text-sm font-medium text-gray-800">{{ $notif['label'] }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">{{ $notif['desc'] }}</div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="{{ $notif['key'] }}" value="1"
                                   {{ ($settings[$notif['key']]->value ?? '1') == '1' ? 'checked' : '' }}
                                   class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer
                                        peer-checked:after:translate-x-full peer-checked:after:border-white
                                        after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                                        after:bg-white after:border-gray-300 after:border after:rounded-full
                                        after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-500"></div>
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Database --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="bg-gray-100 p-2.5 rounded-xl">
                        <i data-lucide="database" class="w-5 h-5 text-gray-500"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900">Database</h3>
                </div>
                <div class="space-y-3">
                    <div class="p-4 bg-gray-50 rounded-xl">
                        <div class="text-xs font-semibold text-gray-500 mb-1">Database Engine</div>
                        <div class="text-sm font-medium text-gray-800">SQLite (Local File)</div>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-xl">
                        <div class="text-xs font-semibold text-gray-500 mb-1">Path</div>
                        <div class="text-xs font-mono text-gray-600">database/database.sqlite</div>
                    </div>
                    <div class="p-4 bg-green-50 border border-green-100 rounded-xl flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                        <span class="text-sm text-green-700 font-medium">Connected & Synced</span>
                    </div>
                </div>
            </div>

        </div>

        <div class="flex justify-end gap-3 mt-6">
            <a href="{{ route('dashboard') }}"
               class="px-6 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition-colors">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl text-sm font-semibold transition-colors flex items-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i> Save Settings
            </button>
        </div>
    </form>
</div>
@endsection
