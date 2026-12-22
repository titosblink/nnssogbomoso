@include('dashboard.header')
@include('dashboard.sidebar')
@include('dashboard.topbar')

<div class="space-y-4">

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center gap-2 text-sm">
        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center gap-2 text-sm">
        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
        {{ session('error') }}
    </div>
    @endif

    <!-- Student Header -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <img src="{{ $ppt ? asset('passport/' . $ppt) : asset('assets/img/passport.jpeg') }}"
                alt="Student Photo" class="w-16 h-16 rounded-xl object-cover border-2 border-gray-100 shrink-0">
            <div class="flex-1">
                <h2 class="text-base font-bold text-gray-900">{{ $fullname }}</h2>
                <p class="text-xs text-gray-500 mt-0.5">Reg No: <span class="font-mono font-semibold text-gray-700">{{ $studid }}</span></p>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 mt-1">{{ $clas }}</span>
            </div>
            <a href="{{ route('viewstudent', $id) }}" class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-200 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Back
            </a>
        </div>
    </div>

    <!-- Upload Passport Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 max-w-md">
        <h3 class="text-sm font-semibold text-gray-900 mb-5">Upload Student Passport Photo</h3>

        <form action="{{ route('uploadpassport') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="student_id" value="{{ $id }}">

            <!-- Preview -->
            <div class="flex items-center gap-5 mb-5">
                <div class="w-24 h-24 rounded-xl overflow-hidden border-2 border-gray-200 shrink-0">
                    <img id="previewImage"
                        src="{{ $ppt ? asset('passport/' . $ppt) : asset('assets/img/passport.jpeg') }}"
                        alt="Preview" class="w-full h-full object-cover">
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700 mb-1">Current Photo</p>
                    <p class="text-xs text-gray-400">Will be replaced when you upload a new one</p>
                </div>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">Select New Photo <span class="text-red-500">*</span></label>
                <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-blue-300 transition-colors cursor-pointer" onclick="document.getElementById('passport').click()">
                    <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-sm text-gray-500" id="fileLabel">Click to select a photo</p>
                    <p class="text-xs text-gray-400 mt-1">JPG, PNG up to 2MB</p>
                </div>
                <input type="file" id="passport" name="passport" accept="image/*" required class="hidden">
            </div>

            <button type="submit" class="w-full px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition-colors">
                Upload Passport
            </button>
        </form>
    </div>

</div>

@push('scripts')
<script>
document.getElementById('passport').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
        document.getElementById('previewImage').src = URL.createObjectURL(file);
        document.getElementById('fileLabel').textContent = file.name;
    }
});
</script>
@endpush

@include('dashboard.footer')
