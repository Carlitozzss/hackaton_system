@extends('layouts.app')

@section('title', 'Upload Files')
@section('page-title', 'Upload Files')
@section('page-subtitle', 'Import teacher profiles and subject catalogs via CSV')

@section('content')
<div class="p-8 space-y-8">

    {{-- Errors & Warnings --}}
    @if(session('errors') && count(session('errors')) > 0)
    <div class="bg-red-50 border border-red-200 rounded-xl p-4">
        <div class="flex items-center gap-2 mb-2 text-red-700 font-semibold text-sm">
            <i data-lucide="x-circle" class="w-4 h-4"></i> Import Errors
        </div>
        <ul class="text-sm text-red-600 space-y-1 list-disc list-inside">
            @foreach(session('errors') as $err)<li>{{ $err }}</li>@endforeach
        </ul>
    </div>
    @endif

    @if(session('warnings') && count(session('warnings')) > 0)
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
        <div class="flex items-center gap-2 mb-2 text-yellow-700 font-semibold text-sm">
            <i data-lucide="alert-triangle" class="w-4 h-4"></i> Warnings
        </div>
        <ul class="text-sm text-yellow-600 space-y-1 list-disc list-inside">
            @foreach(session('warnings') as $w)<li>{{ $w }}</li>@endforeach
        </ul>
    </div>
    @endif

    {{-- Counts --}}
    <div class="grid grid-cols-2 gap-5">
        <div class="bg-white rounded-2xl border border-gray-100 p-5 flex items-center gap-4">
            <div class="bg-primary-50 p-3 rounded-xl">
                <i data-lucide="users" class="w-6 h-6 text-primary-500"></i>
            </div>
            <div>
                <div class="text-2xl font-bold text-gray-900">{{ $teacherCount }}</div>
                <div class="text-sm text-gray-500">Teachers in database</div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5 flex items-center gap-4">
            <div class="bg-blue-50 p-3 rounded-xl">
                <i data-lucide="book-open" class="w-6 h-6 text-blue-500"></i>
            </div>
            <div>
                <div class="text-2xl font-bold text-gray-900">{{ $subjectCount }}</div>
                <div class="text-sm text-gray-500">Subjects in database</div>
            </div>
        </div>
    </div>

    {{-- Upload Forms --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Teachers Upload --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-50">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-semibold text-gray-900">Teacher Profiles CSV</h3>
                        <p class="text-sm text-gray-500 mt-1">Upload faculty data with expertise & availability</p>
                    </div>
                    @if($teacherCount > 0)
                    <form method="POST" action="{{ route('upload.teachers.clear') }}">
                        @csrf @method('DELETE')
                        <button type="submit" data-confirm="Clear all teacher records?"
                                class="text-xs text-red-500 hover:text-red-700 border border-red-200 px-3 py-1.5 rounded-lg hover:bg-red-50 transition-colors">
                            Clear All
                        </button>
                    </form>
                    @endif
                </div>
            </div>

            <form method="POST" action="{{ route('upload.teachers') }}" enctype="multipart/form-data" id="teacher-form">
                @csrf
                <div class="p-6">
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-8 text-center transition-all cursor-pointer hover:border-primary-400 hover:bg-primary-50/50"
                         id="teacher-drop" onclick="document.getElementById('teacher-file').click()">
                        <i data-lucide="upload-cloud" class="w-10 h-10 text-gray-300 mx-auto mb-3"></i>
                        <p class="text-gray-600 font-medium text-sm">Drag & drop or click to select</p>
                        <p class="text-xs text-gray-400 mt-1">CSV file · Max 10MB</p>
                    </div>

                    <input type="file" id="teacher-file" name="file" accept=".csv,.txt" class="hidden"
                           onchange="showFile(this, 'teacher-preview')">

                    {{-- File preview --}}
                    <div id="teacher-preview" class="mt-3 hidden">
                        <div class="flex items-center gap-3 p-3 rounded-xl bg-primary-50 border border-primary-200">
                            <div class="bg-primary-100 p-2 rounded-lg">
                                <i data-lucide="file-text" class="w-4 h-4 text-primary-600"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div id="teacher-filename" class="text-sm font-medium text-gray-800 truncate"></div>
                                <div id="teacher-filesize" class="text-xs text-gray-400"></div>
                            </div>
                            <button type="button" onclick="clearFile('teacher-file','teacher-preview')"
                                    class="p-1 rounded-lg hover:bg-primary-200 text-gray-400 transition-colors">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mt-4 p-4 bg-gray-50 rounded-xl">
                        <div class="text-xs font-semibold text-gray-600 mb-2">Expected CSV columns:</div>
                        <div class="font-mono text-xs text-gray-500 space-y-1">
                            <div><span class="text-primary-600">employee_id</span>, <span class="text-primary-600">name</span>, email, department</div>
                            <div><span class="text-primary-600">expertise</span> (comma-separated), <span class="text-primary-600">max_units</span>, availability</div>
                        </div>
                    </div>

                    <button type="button" id="teacher-submit"
                            onclick="doUpload('teacher-form', 'teacher-file', 'teacher-submit', 'teacher-spinner', 'teacher-btn-label')"
                            class="mt-4 w-full bg-primary-500 hover:bg-primary-600 text-white font-semibold py-3 px-6 rounded-xl transition-colors text-sm flex items-center justify-center gap-2">
                        <span id="teacher-spinner" class="hidden w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                        <i data-lucide="upload" class="w-4 h-4" id="teacher-upload-icon"></i>
                        <span id="teacher-btn-label">Upload Teachers</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Subjects Upload --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-50">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-semibold text-gray-900">Subject Catalog CSV</h3>
                        <p class="text-sm text-gray-500 mt-1">Upload course catalog with expertise requirements</p>
                    </div>
                    @if($subjectCount > 0)
                    <form method="POST" action="{{ route('upload.subjects.clear') }}">
                        @csrf @method('DELETE')
                        <button type="submit" data-confirm="Clear all subject records?"
                                class="text-xs text-red-500 hover:text-red-700 border border-red-200 px-3 py-1.5 rounded-lg hover:bg-red-50 transition-colors">
                            Clear All
                        </button>
                    </form>
                    @endif
                </div>
            </div>

            <form method="POST" action="{{ route('upload.subjects') }}" enctype="multipart/form-data" id="subject-form">
                @csrf
                <div class="p-6">
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-8 text-center transition-all cursor-pointer hover:border-blue-400 hover:bg-blue-50/50"
                         id="subject-drop" onclick="document.getElementById('subject-file').click()">
                        <i data-lucide="file-text" class="w-10 h-10 text-gray-300 mx-auto mb-3"></i>
                        <p class="text-gray-600 font-medium text-sm">Drag & drop or click to select</p>
                        <p class="text-xs text-gray-400 mt-1">CSV file · Max 10MB</p>
                    </div>

                    <input type="file" id="subject-file" name="file" accept=".csv,.txt" class="hidden"
                           onchange="showFile(this, 'subject-preview')">

                    <div id="subject-preview" class="mt-3 hidden">
                        <div class="flex items-center gap-3 p-3 rounded-xl bg-blue-50 border border-blue-200">
                            <div class="bg-blue-100 p-2 rounded-lg">
                                <i data-lucide="file-text" class="w-4 h-4 text-blue-600"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div id="subject-filename" class="text-sm font-medium text-gray-800 truncate"></div>
                                <div id="subject-filesize" class="text-xs text-gray-400"></div>
                            </div>
                            <button type="button" onclick="clearFile('subject-file','subject-preview')"
                                    class="p-1 rounded-lg hover:bg-blue-200 text-gray-400 transition-colors">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mt-4 p-4 bg-gray-50 rounded-xl">
                        <div class="text-xs font-semibold text-gray-600 mb-2">Expected CSV columns:</div>
                        <div class="font-mono text-xs text-gray-500 space-y-1">
                            <div><span class="text-blue-600">code</span>, <span class="text-blue-600">name</span>, <span class="text-blue-600">units</span>, department</div>
                            <div><span class="text-blue-600">required_expertise</span> (comma-separated), prerequisites</div>
                        </div>
                    </div>

                    <button type="button" id="subject-submit"
                            onclick="doUpload('subject-form', 'subject-file', 'subject-submit', 'subject-spinner', 'subject-btn-label')"
                            class="mt-4 w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-xl transition-colors text-sm flex items-center justify-center gap-2">
                        <span id="subject-spinner" class="hidden w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                        <i data-lucide="upload" class="w-4 h-4" id="subject-upload-icon"></i>
                        <span id="subject-btn-label">Upload Subjects</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Sample Downloads --}}
    <div class="bg-primary-50 border border-primary-100 rounded-2xl p-6">
        <div class="flex items-start gap-4">
            <div class="bg-primary-100 p-3 rounded-xl flex-shrink-0">
                <i data-lucide="info" class="w-5 h-5 text-primary-600"></i>
            </div>
            <div class="flex-1">
                <h4 class="font-semibold text-primary-900 mb-1">Need a template?</h4>
                <p class="text-sm text-primary-700 mb-3">Download sample CSV files to see the expected format.</p>
                <div class="flex gap-3 flex-wrap">
                    <a href="{{ route('upload') }}?sample=teachers"
                       class="text-sm font-semibold text-primary-600 border border-primary-300 px-4 py-2 rounded-xl hover:bg-primary-100 transition-colors inline-flex items-center gap-2">
                        <i data-lucide="download" class="w-4 h-4"></i> Teachers Sample
                    </a>
                    <a href="{{ route('upload') }}?sample=subjects"
                       class="text-sm font-semibold text-primary-600 border border-primary-300 px-4 py-2 rounded-xl hover:bg-primary-100 transition-colors inline-flex items-center gap-2">
                        <i data-lucide="download" class="w-4 h-4"></i> Subjects Sample
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Upload History --}}
    @if($uploadedFiles->isNotEmpty())
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-semibold text-gray-900">Upload History</h3>
            <span class="text-xs text-gray-400 bg-gray-100 px-3 py-1 rounded-full">{{ method_exists($uploadedFiles, "total") ? $uploadedFiles->total() : $uploadedFiles->count() }} total</span>
        </div>
        <div class="space-y-3 mb-5">
            @foreach($uploadedFiles as $log)
            <div class="flex items-center gap-4 p-3 rounded-xl bg-gray-50">
                <div class="w-2 h-2 rounded-full flex-shrink-0
                    {{ $log->status === 'success' ? 'bg-green-400' : ($log->status === 'error' ? 'bg-red-400' : 'bg-yellow-400') }}"></div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium text-gray-800">{{ $log->action }}</div>
                    <div class="text-xs text-gray-400">{{ $log->description }}</div>
                </div>
                <div class="text-xs text-gray-400 flex-shrink-0">{{ $log->created_at->diffForHumans() }}</div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if(method_exists($uploadedFiles, "hasPages") && $uploadedFiles->hasPages())
        <div class="flex items-center justify-center gap-1">
            {{-- Prev --}}
            @if($uploadedFiles->onFirstPage())
            <span class="w-9 h-9 flex items-center justify-center rounded-xl bg-gray-100 text-gray-300 cursor-not-allowed">
                <i data-lucide="chevron-left" class="w-4 h-4"></i>
            </span>
            @else
            <a href="{{ $uploadedFiles->previousPageUrl() }}"
               class="w-9 h-9 flex items-center justify-center rounded-xl border border-gray-200 text-gray-500 hover:bg-gray-50 transition-colors">
                <i data-lucide="chevron-left" class="w-4 h-4"></i>
            </a>
            @endif

            {{-- Page Numbers --}}
            @foreach($uploadedFiles->getUrlRange(1, $uploadedFiles->lastPage()) as $page => $url)
                @if($page == $uploadedFiles->currentPage())
                <span class="w-9 h-9 flex items-center justify-center rounded-xl bg-primary-500 text-white text-sm font-semibold">
                    {{ $page }}
                </span>
                @elseif($page == 1 || $page == $uploadedFiles->lastPage() || abs($page - $uploadedFiles->currentPage()) <= 1)
                <a href="{{ $url }}"
                   class="w-9 h-9 flex items-center justify-center rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 text-sm transition-colors">
                    {{ $page }}
                </a>
                @elseif(abs($page - $uploadedFiles->currentPage()) == 2)
                <span class="w-9 h-9 flex items-center justify-center text-gray-400 text-sm">…</span>
                @endif
            @endforeach

            {{-- Next --}}
            @if($uploadedFiles->hasMorePages())
            <a href="{{ $uploadedFiles->nextPageUrl() }}"
               class="w-9 h-9 flex items-center justify-center rounded-xl border border-gray-200 text-gray-500 hover:bg-gray-50 transition-colors">
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </a>
            @else
            <span class="w-9 h-9 flex items-center justify-center rounded-xl bg-gray-100 text-gray-300 cursor-not-allowed">
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </span>
            @endif
        </div>
        @endif
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
function showFile(input, previewId) {
    const file = input.files[0];
    if (!file) return;
    const prefix = previewId.replace('-preview', '');
    document.getElementById(prefix + '-filename').textContent = file.name;
    document.getElementById(prefix + '-filesize').textContent =
        file.size < 1024 * 1024
            ? (file.size / 1024).toFixed(1) + ' KB'
            : (file.size / 1024 / 1024).toFixed(2) + ' MB';
    document.getElementById(previewId).classList.remove('hidden');
    lucide.createIcons();
}

function clearFile(inputId, previewId) {
    document.getElementById(inputId).value = '';
    document.getElementById(previewId).classList.add('hidden');
}

function doUpload(formId, inputId, btnId, spinnerId, labelId) {
    const input = document.getElementById(inputId);
    if (!input.files.length) {
        alert('Please select a CSV file first.');
        return;
    }
    // Show loading state
    document.getElementById(spinnerId).classList.remove('hidden');
    document.getElementById(btnId.replace('-submit','') + '-upload-icon')?.classList.add('hidden');
    document.getElementById(labelId).textContent = 'Uploading...';
    document.getElementById(btnId).disabled = true;
    // Actually submit the form
    document.getElementById(formId).submit();
}

// Drag and drop
['teacher-drop', 'subject-drop'].forEach(id => {
    const zone = document.getElementById(id);
    if (!zone) return;
    const isTeacher = id.includes('teacher');
    const inputId   = isTeacher ? 'teacher-file' : 'subject-file';
    const previewId = isTeacher ? 'teacher-preview' : 'subject-preview';

    zone.addEventListener('dragover',  e => { e.preventDefault(); zone.classList.add('opacity-70'); });
    zone.addEventListener('dragleave', () => zone.classList.remove('opacity-70'));
    zone.addEventListener('drop', e => {
        e.preventDefault();
        zone.classList.remove('opacity-70');
        const files = e.dataTransfer.files;
        if (files.length) {
            const input = document.getElementById(inputId);
            const dt = new DataTransfer();
            dt.items.add(files[0]); // take first file only
            input.files = dt.files;
            showFile(input, previewId);
        }
    });
});
</script>
@endpush