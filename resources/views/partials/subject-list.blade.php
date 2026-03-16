@php
    $dayColors = [
        'mon'=>'bg-blue-500','tue'=>'bg-violet-500','wed'=>'bg-emerald-500',
        'thu'=>'bg-fuchsia-500','fri'=>'bg-rose-500','sat'=>'bg-orange-500','sun'=>'bg-red-600',
    ];
@endphp

@forelse($subjects as $subject)
@php
    // Get ALL assignments for this subject (a subject can have multiple over time)
    $assignments = \App\Models\Assignment::with('teacher')
        ->where('subject_id', $subject->id)
        ->whereIn('status', ['approved', 'flagged', 'pending'])
        ->get();
@endphp
<div class="border border-gray-100 rounded-xl overflow-hidden mb-3">

    {{-- Subject Header --}}
    <div class="flex items-center justify-between px-4 py-3 bg-gray-50 border-b border-gray-100">
        <div class="flex items-center gap-3 min-w-0">
            <div class="bg-blue-100 p-1.5 rounded-lg flex-shrink-0">
                <i data-lucide="book-open" class="w-4 h-4 text-blue-600"></i>
            </div>
            <div class="min-w-0">
                <div class="font-semibold text-gray-900 text-sm">{{ $subject->name }}</div>
                <div class="flex items-center gap-2 mt-0.5">
                    <span class="text-xs font-mono text-gray-400">{{ $subject->code }}</span>
                    <span class="text-xs bg-gray-200 text-gray-600 px-2 py-0.5 rounded font-medium">{{ $subject->units }} units</span>
                    @if($subject->department)
                    <span class="text-xs text-gray-400">{{ $subject->department }}</span>
                    @endif
                </div>
            </div>
        </div>
        {{-- Status --}}
        @if($subject->status === 'assigned')
            <span class="text-xs font-semibold bg-green-100 text-green-700 px-2.5 py-1 rounded-full flex-shrink-0">ASSIGNED</span>
        @else
            <span class="text-xs font-semibold bg-yellow-100 text-yellow-700 px-2.5 py-1 rounded-full flex-shrink-0">UNASSIGNED</span>
        @endif
    </div>

    {{-- Professor(s) under this subject --}}
    @if($assignments->isNotEmpty())
    <div class="divide-y divide-gray-50">
        @foreach($assignments as $a)
        @php
            $t = $a->teacher;
            if (!$t) continue;
            // Parse teacher availability
            $avGrouped = [];
            foreach ($t->availability ?? [] as $slot) {
                $slot = trim($slot);
                if (str_contains($slot, ':')) {
                    $cp = strpos($slot, ':');
                    $d  = strtolower(trim(substr($slot, 0, $cp)));
                    $tm = trim(substr($slot, $cp + 1));
                    $avGrouped[$d][] = $tm;
                }
            }
            $pct      = $t->load_percentage;
            $txtColor = $pct >= 90 ? 'text-red-600' : ($pct >= 75 ? 'text-yellow-600' : 'text-green-600');
        @endphp
        <div class="px-4 py-3 bg-white">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-start gap-2.5 flex-1 min-w-0">
                    {{-- Prof avatar --}}
                    <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <span class="text-xs font-bold text-primary-600">
                            {{ collect(explode(' ', $t->name))->map(fn($w)=>strtoupper(substr($w,0,1)))->take(2)->join('') }}
                        </span>
                    </div>
                    <div class="flex-1 min-w-0">
                        {{-- Prof name + load --}}
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-sm font-semibold text-gray-800">{{ $t->name }}</span>
                            <span class="text-xs text-gray-400">{{ $t->employee_id }}</span>
                            <span class="text-xs {{ $txtColor }} font-medium">{{ $t->total_assigned_units }}/{{ $t->max_units }} units</span>
                        </div>
                        <div class="text-xs text-gray-400 mb-2">{{ $t->department }}</div>

                        {{-- Assigned slot + full availability --}}
                        @if(!empty($avGrouped))
                        <div class="space-y-1">
                            @foreach($avGrouped as $day => $times)
                            @php $dc = $dayColors[$day] ?? 'bg-indigo-500'; @endphp
                            <div class="flex items-center gap-1 flex-wrap">
                                <span class="{{ $dc }} text-white text-xs font-bold px-1.5 py-0.5 rounded w-9 text-center leading-4 flex-shrink-0">
                                    {{ ucfirst($day) }}
                                </span>
                                @foreach($times as $tm)
                                @php $isAssigned = $a->assigned_day === ucfirst($day) && $a->assigned_time === $tm; @endphp
                                @if($isAssigned)
                                <span class="inline-flex items-center gap-1 text-xs font-semibold border-2 px-1.5 py-0.5 rounded leading-4 bg-primary-50 text-primary-700 border-primary-300">
                                    <i data-lucide="check-circle" class="w-3 h-3"></i>{{ $tm }}
                                </span>
                                @else
                                <span class="text-xs border px-1.5 py-0.5 rounded leading-4 bg-white border-gray-200 text-gray-500">
                                    {{ $tm }}
                                </span>
                                @endif
                                @endforeach
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                {{-- Match badge --}}
                <div class="flex-shrink-0 text-right">
                    <span class="text-xs font-bold px-2 py-0.5 rounded-md
                        {{ $a->match_type === 'expertise' ? 'bg-yellow-100 text-yellow-800' :
                           ($a->match_type === 'manual_override' ? 'bg-purple-100 text-purple-700' : 'bg-blue-50 text-blue-700') }}">
                        {{ $a->match_score }}/100
                    </span>
                    <div class="text-xs text-gray-400 mt-0.5">{{ $a->match_type_label }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="px-4 py-3 bg-white text-xs text-gray-400 italic flex items-center gap-2">
        <i data-lucide="user-x" class="w-3.5 h-3.5"></i> No professor assigned yet
    </div>
    @endif

</div>
@empty
<div class="text-center py-12 text-gray-400 text-sm">
    <i data-lucide="inbox" class="w-10 h-10 mx-auto mb-2 opacity-30"></i>
    No subjects found.
</div>
@endforelse