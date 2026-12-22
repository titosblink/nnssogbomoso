@include('dashboard.header')
@include('dashboard.sidebar')
@include('dashboard.topbar')

<div>
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Commandant Signature</h1>
            <p class="text-xs text-gray-500 mt-0.5">Upload or draw the commandant's signature. It will appear on every student result slip.</p>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-4 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm font-medium">
        {{ session('error') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Current Signature Preview --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100">
                <h2 class="text-sm font-bold text-gray-800">Current Signature</h2>
                <p class="text-xs text-gray-500 mt-0.5">This is what appears on student result slips.</p>
            </div>
            <div class="px-5 py-6 flex flex-col items-center gap-4">
                @if($hasSignature)
                <div class="border border-gray-200 rounded-lg p-4 bg-gray-50 w-full flex items-center justify-center min-h-32">
                    <img src="{{ $sigUrl }}" alt="Commandant Signature"
                        class="max-h-40 max-w-full object-contain">
                </div>
                <div class="flex items-center gap-2 w-full">
                    <span class="text-xs text-emerald-600 font-semibold flex items-center gap-1">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Signature is active
                    </span>
                    <form method="POST" action="{{ route('commandant.signature.delete') }}" class="ml-auto"
                        onsubmit="return confirm('Clear the commandant signature? Students will no longer see it on result slips.')">
                        @csrf
                        <button type="submit"
                            class="text-xs text-red-600 hover:text-red-700 font-semibold flex items-center gap-1 px-3 py-1.5 border border-red-200 rounded-lg hover:bg-red-50 transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="3 6 5 6 21 6"/><path stroke-linecap="round" stroke-linejoin="round" d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6m5 0V4a1 1 0 011-1h2a1 1 0 011 1v2"/>
                            </svg>
                            Clear Signature
                        </button>
                    </form>
                </div>
                @else
                <div class="border-2 border-dashed border-gray-200 rounded-lg p-8 w-full flex flex-col items-center justify-center min-h-32 text-center">
                    <svg class="w-10 h-10 text-gray-300 mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                    <p class="text-sm text-gray-400 font-medium">No signature set</p>
                    <p class="text-xs text-gray-400 mt-1">Upload an image or draw below to add one</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Upload + Draw Panel --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">

            {{-- Tabs --}}
            <div class="flex border-b border-gray-200 bg-gray-50 px-4 pt-2 gap-1">
                <button onclick="switchSigTab('upload')" id="sig-tab-upload"
                    class="px-4 py-2 text-sm font-medium rounded-t-lg border-b-2 border-blue-600 text-blue-600 bg-white -mb-px transition-colors">
                    Upload Image
                </button>
                <button onclick="switchSigTab('draw')" id="sig-tab-draw"
                    class="px-4 py-2 text-sm font-medium rounded-t-lg border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:bg-white/60 transition-colors">
                    Draw Signature
                </button>
            </div>

            {{-- Upload tab --}}
            <div id="sig-panel-upload" class="p-5">
                <p class="text-xs text-gray-500 mb-4">Upload a PNG or JPG image of the commandant's signature. For best results use a signature on a white or transparent background.</p>
                <form method="POST" action="{{ route('commandant.signature.save') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Select signature image</label>
                        <input type="file" name="signature_file" accept="image/png,image/jpeg,image/jpg"
                            class="block w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-gray-300 rounded-lg p-1 cursor-pointer"
                            required>
                        <p class="text-xs text-gray-400 mt-1">PNG or JPG, max 3 MB</p>
                    </div>
                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2.5 rounded-lg transition-colors">
                        Upload &amp; Save Signature
                    </button>
                </form>
            </div>

            {{-- Draw tab --}}
            <div id="sig-panel-draw" class="hidden p-5">
                <p class="text-xs text-gray-500 mb-3">Draw the commandant's signature below using your mouse or finger on a touchscreen.</p>

                <div class="border-2 border-gray-300 rounded-lg overflow-hidden mb-3 bg-white relative">
                    <canvas id="sig-canvas" width="460" height="200"
                        class="w-full cursor-crosshair touch-none block"
                        style="background:#fff;"></canvas>
                    <div id="sig-hint" class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <p class="text-gray-300 text-sm select-none">Sign here</p>
                    </div>
                </div>

                <div class="flex gap-2 mb-4">
                    <button onclick="clearCanvas()"
                        class="flex-1 border border-gray-300 text-gray-600 hover:bg-gray-50 text-sm font-medium py-2 rounded-lg transition-colors">
                        Clear
                    </button>
                    <button onclick="undoStroke()"
                        class="flex-1 border border-gray-300 text-gray-600 hover:bg-gray-50 text-sm font-medium py-2 rounded-lg transition-colors">
                        Undo
                    </button>
                </div>

                <form method="POST" action="{{ route('commandant.signature.save') }}" id="draw-form">
                    @csrf
                    <input type="hidden" name="signature_data" id="sig-data-input">
                    <button type="button" onclick="saveDrawnSignature()"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2.5 rounded-lg transition-colors">
                        Save Drawn Signature
                    </button>
                </form>
            </div>

        </div>
    </div>

    {{-- Preview on result slip --}}
    <div class="mt-6 bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-100">
            <h2 class="text-sm font-bold text-gray-800">How it appears on the result slip</h2>
        </div>
        <div class="px-5 py-5">
            <div class="border border-gray-200 rounded-lg p-4 bg-gray-50 max-w-md">
                <p class="text-xs font-bold text-gray-500 mb-3">COMMANDANT</p>
                <div class="border-b border-gray-400 pb-2 mb-1 min-h-14 flex items-end">
                    @if($hasSignature)
                    <img src="{{ $sigUrl }}" alt="Commandant Signature" class="max-h-12 max-w-48 object-contain">
                    @else
                    <span class="text-gray-300 text-xs">— signature will appear here —</span>
                    @endif
                </div>
                <p class="text-xs text-gray-600 font-semibold">Signature</p>
            </div>
        </div>
    </div>

</div>

<script>
// ---- Tab switcher ----
function switchSigTab(tab) {
    ['upload', 'draw'].forEach(function(t) {
        document.getElementById('sig-panel-' + t).classList.toggle('hidden', t !== tab);
        var btn = document.getElementById('sig-tab-' + t);
        if (t === tab) {
            btn.classList.add('border-blue-600', 'text-blue-600', 'bg-white');
            btn.classList.remove('border-transparent', 'text-gray-500');
        } else {
            btn.classList.remove('border-blue-600', 'text-blue-600', 'bg-white');
            btn.classList.add('border-transparent', 'text-gray-500');
        }
    });
}

// ---- Canvas signature pad ----
var canvas   = document.getElementById('sig-canvas');
var ctx      = canvas.getContext('2d');
var drawing  = false;
var strokes  = [];          // history of strokes for undo
var current  = [];          // current stroke points
var hint     = document.getElementById('sig-hint');
var hasMark  = false;

ctx.strokeStyle = '#111';
ctx.lineWidth   = 2.5;
ctx.lineCap     = 'round';
ctx.lineJoin    = 'round';

function getPos(e) {
    var rect = canvas.getBoundingClientRect();
    var scaleX = canvas.width  / rect.width;
    var scaleY = canvas.height / rect.height;
    var src = e.touches ? e.touches[0] : e;
    return {
        x: (src.clientX - rect.left) * scaleX,
        y: (src.clientY - rect.top)  * scaleY
    };
}

function startDraw(e) {
    e.preventDefault();
    drawing = true;
    current = [];
    var p = getPos(e);
    current.push(p);
    ctx.beginPath();
    ctx.moveTo(p.x, p.y);
    if (!hasMark) { hint.style.display = 'none'; hasMark = true; }
}

function moveDraw(e) {
    if (!drawing) return;
    e.preventDefault();
    var p = getPos(e);
    current.push(p);
    ctx.lineTo(p.x, p.y);
    ctx.stroke();
}

function endDraw(e) {
    if (!drawing) return;
    drawing = false;
    if (current.length) strokes.push(current.slice());
    current = [];
}

canvas.addEventListener('mousedown',  startDraw);
canvas.addEventListener('mousemove',  moveDraw);
canvas.addEventListener('mouseup',    endDraw);
canvas.addEventListener('mouseleave', endDraw);
canvas.addEventListener('touchstart', startDraw, { passive: false });
canvas.addEventListener('touchmove',  moveDraw,  { passive: false });
canvas.addEventListener('touchend',   endDraw);

function clearCanvas() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    strokes = [];
    hasMark = false;
    hint.style.display = '';
}

function undoStroke() {
    if (!strokes.length) return;
    strokes.pop();
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    strokes.forEach(function(stroke) {
        if (!stroke.length) return;
        ctx.beginPath();
        ctx.moveTo(stroke[0].x, stroke[0].y);
        stroke.forEach(function(p) { ctx.lineTo(p.x, p.y); });
        ctx.stroke();
    });
    if (!strokes.length) { hasMark = false; hint.style.display = ''; }
}

function saveDrawnSignature() {
    if (!hasMark) {
        alert('Please draw a signature before saving.');
        return;
    }
    document.getElementById('sig-data-input').value = canvas.toDataURL('image/png');
    document.getElementById('draw-form').submit();
}
</script>

@include('dashboard.footer')
