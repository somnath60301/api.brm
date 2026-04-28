@extends('layouts.lay_app')

@section('content')
    <div class="flex gap-6">

        {{-- Sidebar Nav --}}
        <aside class="w-64 shrink-0 hidden md:block">
            <div class="sticky top-6 bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="bg-red-700 px-4 py-3">
                    <p class="text-white font-semibold text-sm">API Reference</p>
                    <p class="text-red-200 text-xs mt-0.5 break-all font-mono">{{ config('app.url') }}/api</p>
                </div>
                <nav id="api-nav" class="p-3 space-y-0.5 text-sm">
                    <a href="#overview"      data-section="overview"      class="nav-link flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-50 text-gray-700 font-medium">
                        <span class="text-xs font-bold text-gray-400 w-10">INFO</span> Overview
                    </a>
                    <a href="#quickstart"    data-section="quickstart"    class="nav-link flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-50 text-gray-700 font-medium">
                        <span class="text-xs font-bold text-gray-400 w-10">GUIDE</span> Quick Start
                    </a>
                    <div class="px-3 pt-2 pb-1">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Endpoints</p>
                    </div>
                    <a href="#ranges"        data-section="ranges"        class="nav-link flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-50 text-gray-700 font-medium">
                        <span class="text-xs font-bold bg-blue-100 text-blue-700 px-1.5 py-0.5 rounded w-10 text-center">GET</span> Ranges
                    </a>
                    <a href="#list-reports"  data-section="list-reports"  class="nav-link flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-50 text-gray-700 font-medium">
                        <span class="text-xs font-bold bg-blue-100 text-blue-700 px-1.5 py-0.5 rounded w-10 text-center">GET</span> List Reports
                    </a>
                    <a href="#get-report"    data-section="get-report"    class="nav-link flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-50 text-gray-700 font-medium">
                        <span class="text-xs font-bold bg-blue-100 text-blue-700 px-1.5 py-0.5 rounded w-10 text-center">GET</span> Get Report
                    </a>
                    <a href="#create-report" data-section="create-report" class="nav-link flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-50 text-gray-700 font-medium">
                        <span class="text-xs font-bold bg-green-100 text-green-700 px-1.5 py-0.5 rounded w-10 text-center">POST</span> Create Report
                    </a>
                    <a href="#extract"       data-section="extract"       class="nav-link flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-50 text-gray-700 font-medium">
                        <span class="text-xs font-bold bg-green-100 text-green-700 px-1.5 py-0.5 rounded w-10 text-center">POST</span> Extract (OCR)
                    </a>
                    <a href="#delete-report" data-section="delete-report" class="nav-link flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-50 text-gray-700 font-medium">
                        <span class="text-xs font-bold bg-red-100 text-red-700 px-1.5 py-0.5 rounded w-10 text-center">DEL</span> Delete Report
                    </a>
                    <div class="px-3 pt-2 pb-1">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Reference</p>
                    </div>
                    <a href="#marker-table"  data-section="marker-table"  class="nav-link flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-50 text-gray-700 font-medium">
                        <span class="text-xs font-bold text-gray-400 w-10">REF</span> All Markers
                    </a>
                    <a href="#status-codes"  data-section="status-codes"  class="nav-link flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-50 text-gray-700 font-medium">
                        <span class="text-xs font-bold text-gray-400 w-10">REF</span> Status Codes
                    </a>
                </nav>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 min-w-0 space-y-8">

            {{-- Overview --}}
            <section id="overview" class="scroll-mt-6">
                <h1 class="text-2xl font-bold text-gray-900">Blood Report Manager — API Docs</h1>
                <p class="text-gray-500 mt-1">REST API for managing blood test reports. All endpoints return JSON. No authentication required.</p>
                <div class="mt-4 grid sm:grid-cols-3 gap-3 text-sm">
                    <div class="bg-gray-900 text-green-400 font-mono px-4 py-3 rounded-xl border border-gray-700">
                        <p class="text-gray-500 text-xs mb-1">Base URL</p>
                        <p class="break-all">{{ config('app.url') }}/api</p>
                    </div>
                    <div class="bg-white border border-gray-200 px-4 py-3 rounded-xl">
                        <p class="text-gray-400 text-xs mb-1">Request Format</p>
                        <p class="font-mono text-gray-700">application/json<br><span class="text-gray-400">multipart/form-data (extract)</span></p>
                    </div>
                    <div class="bg-white border border-gray-200 px-4 py-3 rounded-xl">
                        <p class="text-gray-400 text-xs mb-1">Response Format</p>
                        <p class="font-mono text-gray-700">application/json<br><span class="text-gray-400">UTF-8 encoded</span></p>
                    </div>
                </div>
            </section>

            {{-- Quick Start --}}
            <section id="quickstart" class="scroll-mt-6 bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h2 class="font-semibold text-gray-800">Quick Start</h2>
                    <p class="text-sm text-gray-500 mt-0.5">Two common workflows to get started immediately.</p>
                </div>
                <div class="px-6 py-5 space-y-6">
                    <div>
                        <p class="text-sm font-semibold text-gray-700 mb-3">Workflow A — Enter values manually</p>
                        <div class="flex flex-wrap items-center gap-2 text-xs mb-3">
                            <div class="bg-green-50 border border-green-200 text-green-800 px-3 py-2 rounded-lg font-mono">POST /api/reports</div>
                            <span class="text-gray-400">→</span>
                            <div class="bg-blue-50 border border-blue-200 text-blue-800 px-3 py-2 rounded-lg font-mono">GET /api/reports/{'{id}'}</div>
                            <span class="text-gray-400">→</span>
                            <div class="bg-gray-50 border border-gray-200 text-gray-600 px-3 py-2 rounded-lg">Consume report</div>
                        </div>
                    </div>
                    <hr class="border-gray-100">
                    <div>
                        <p class="text-sm font-semibold text-gray-700 mb-3">Workflow B — Upload a PDF/image (OCR → create)</p>
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <div class="bg-green-50 border border-green-200 text-green-800 px-3 py-2 rounded-lg font-mono">POST /api/reports/extract</div>
                            <span class="text-gray-400">→</span>
                            <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-3 py-2 rounded-lg">Review extracted values</div>
                            <span class="text-gray-400">→</span>
                            <div class="bg-green-50 border border-green-200 text-green-800 px-3 py-2 rounded-lg font-mono">POST /api/reports</div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ═══════════════════════════════════════ GET /ranges ══ --}}
            <section id="ranges" class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden scroll-mt-6">
                <div class="flex flex-wrap items-center gap-3 px-6 py-4 border-b border-gray-100">
                    <span class="text-sm font-bold bg-blue-100 text-blue-700 px-2.5 py-1 rounded-lg">GET</span>
                    <code class="text-base font-mono font-semibold text-gray-800">/api/ranges</code>
                    <span class="ml-auto text-sm text-gray-500">Returns reference ranges for all blood markers</span>
                </div>
                <div class="px-6 py-5 space-y-5">
                    <p class="text-gray-600 text-sm">Returns the min/max reference ranges, units, and labels for every supported marker. Gender-specific markers have nested <code class="bg-gray-100 px-1 rounded">m</code>/<code class="bg-gray-100 px-1 rounded">f</code> keys.</p>

                    {{-- Code tabs --}}
                    <div data-tab-group>
                        <div class="flex gap-1 mb-2">
                            <button data-tab="curl" class="text-xs px-3 py-1.5 rounded-lg font-mono transition bg-gray-800 text-white">curl</button>
                            <button data-tab="php"  class="text-xs px-3 py-1.5 rounded-lg font-mono transition bg-gray-100 text-gray-600 hover:bg-gray-200">PHP</button>
                            <button data-tab="js"   class="text-xs px-3 py-1.5 rounded-lg font-mono transition bg-gray-100 text-gray-600 hover:bg-gray-200">JavaScript</button>
                            <button onclick="copyCode(this)" class="ml-auto text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-2 py-1 rounded transition">Copy</button>
                        </div>
                        <div data-tab-panel="curl">
                            <pre class="bg-gray-900 text-yellow-300 text-xs rounded-lg p-4 overflow-x-auto"><code>curl -s "{{ config('app.url') }}/api/ranges"</code></pre>
                        </div>
                        <div data-tab-panel="php" style="display:none">
                        <pre class="bg-gray-900 text-yellow-300 text-xs rounded-lg p-4 overflow-x-auto"><code>$response = file_get_contents('{{ config('app.url') }}/api/ranges');
$ranges   = json_decode($response, true);

foreach ($ranges as $key => $range) {
    echo $range['label'] . ' (' . $range['unit'] . ')' . PHP_EOL;
}</code></pre>
                        </div>
                        <div data-tab-panel="js" style="display:none">
                        <pre class="bg-gray-900 text-yellow-300 text-xs rounded-lg p-4 overflow-x-auto"><code>const res    = await fetch('{{ config('app.url') }}/api/ranges');
const ranges = await res.json();

Object.entries(ranges).forEach(([key, range]) => {
    console.log(key, range.label, range.unit);
});</code></pre>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Response 200</p>
                            <button onclick="copyCode(this)" class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-2 py-1 rounded transition">Copy</button>
                        </div>
                        <pre class="bg-gray-900 text-green-400 text-xs rounded-lg p-4 overflow-x-auto"><code>{
  "hemoglobin": {
    "m": { "min": 13.5, "max": 17.5 },
    "f": { "min": 12.0, "max": 15.5 },
    "unit": "g/dL",
    "label": "Hemoglobin"
  },
  "wbc": { "min": 4.0, "max": 11.0, "unit": "K/µL", "label": "WBC Count" },
  "glucose": { "min": 70, "max": 99, "unit": "mg/dL", "label": "Fasting Glucose" }
  // ... all supported markers
}</code></pre>
                    </div>

                    {{-- Run panel --}}
                    <div id="runner-ranges" class="border border-indigo-200 rounded-xl overflow-hidden">
                        <div class="flex items-center gap-3 px-4 py-3 bg-indigo-50 border-b border-indigo-200">
                            <span class="text-xs font-bold text-indigo-600 uppercase tracking-wide">Try it</span>
                            <code class="text-xs font-mono text-gray-600 flex-1">GET {{ config('app.url') }}/api/ranges</code>
                            <button data-run-btn class="text-xs bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white px-4 py-1.5 rounded-lg font-semibold transition">
                                <span data-run-label>▶ Run</span>
                            </button>
                        </div>
                        <div data-result style="display:none" class="px-4 py-3">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Response</span>
                                <span data-status class="text-xs font-mono font-bold px-2 py-0.5 rounded"></span>
                                <button onclick="copyCode(this)" class="ml-auto text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-2 py-1 rounded transition">Copy</button>
                            </div>
                            <pre class="bg-gray-900 text-green-400 text-xs rounded-lg p-3 overflow-x-auto max-h-72"><code data-output></code></pre>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ═══════════════════════════════ GET /reports ══ --}}
            <section id="list-reports" class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden scroll-mt-6">
                <div class="flex flex-wrap items-center gap-3 px-6 py-4 border-b border-gray-100">
                    <span class="text-sm font-bold bg-blue-100 text-blue-700 px-2.5 py-1 rounded-lg">GET</span>
                    <code class="text-base font-mono font-semibold text-gray-800">/api/reports</code>
                    <span class="ml-auto text-sm text-gray-500">Paginated list of reports</span>
                </div>
                <div class="px-6 py-5 space-y-5">
                    <p class="text-gray-600 text-sm">Returns a paginated list of all stored reports, sorted newest first. Each item is a summary — for full test results use <a href="#get-report" class="text-red-600 underline">GET /api/reports/{'{id}'}</a>.</p>

                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Query Parameters</p>
                        <table class="w-full text-sm border border-gray-100 rounded-lg overflow-hidden">
                            <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                            <tr><th class="text-left px-4 py-2">Param</th><th class="text-left px-4 py-2">Type</th><th class="text-left px-4 py-2">Default</th><th class="text-left px-4 py-2">Constraints</th><th class="text-left px-4 py-2">Description</th></tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                            <tr><td class="px-4 py-2 font-mono text-gray-800">page</td><td class="px-4 py-2 text-gray-500">integer</td><td class="px-4 py-2 text-gray-500">1</td><td class="px-4 py-2 text-gray-500">≥ 1</td><td class="px-4 py-2 text-gray-600">Page number</td></tr>
                            <tr><td class="px-4 py-2 font-mono text-gray-800">per_page</td><td class="px-4 py-2 text-gray-500">integer</td><td class="px-4 py-2 text-gray-500">10</td><td class="px-4 py-2 text-gray-500">1 – 100</td><td class="px-4 py-2 text-gray-600">Results per page</td></tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Code tabs --}}
                    <div data-tab-group>
                        <div class="flex gap-1 mb-2">
                            <button data-tab="curl" class="text-xs px-3 py-1.5 rounded-lg font-mono transition bg-gray-800 text-white">curl</button>
                            <button data-tab="php"  class="text-xs px-3 py-1.5 rounded-lg font-mono transition bg-gray-100 text-gray-600 hover:bg-gray-200">PHP</button>
                            <button data-tab="js"   class="text-xs px-3 py-1.5 rounded-lg font-mono transition bg-gray-100 text-gray-600 hover:bg-gray-200">JavaScript</button>
                            <button onclick="copyCode(this)" class="ml-auto text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-2 py-1 rounded transition">Copy</button>
                        </div>
                        <div data-tab-panel="curl">
                            <pre class="bg-gray-900 text-yellow-300 text-xs rounded-lg p-4 overflow-x-auto"><code>curl -s "{{ config('app.url') }}/api/reports?page=1&per_page=10"</code></pre>
                        </div>
                        <div data-tab-panel="php" style="display:none">
                        <pre class="bg-gray-900 text-yellow-300 text-xs rounded-lg p-4 overflow-x-auto"><code>$response = file_get_contents('{{ config('app.url') }}/api/reports?page=1&per_page=10');
$data     = json_decode($response, true);

echo 'Total: ' . $data['total'] . PHP_EOL;
foreach ($data['data'] as $report) {
    echo $report['patient_name'] . ' — ' . $report['overall_status'] . PHP_EOL;
}</code></pre>
                        </div>
                        <div data-tab-panel="js" style="display:none">
                        <pre class="bg-gray-900 text-yellow-300 text-xs rounded-lg p-4 overflow-x-auto"><code>const res  = await fetch('{{ config('app.url') }}/api/reports?page=1&per_page=10');
const data = await res.json();

console.log('Total reports:', data.total);
data.data.forEach(r => console.log(r.patient_name, r.overall_status));</code></pre>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Response 200</p>
                            <button onclick="copyCode(this)" class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-2 py-1 rounded transition">Copy</button>
                        </div>
                        <pre class="bg-gray-900 text-green-400 text-xs rounded-lg p-4 overflow-x-auto"><code>{
  "data": [
    {
      "id": "01hx9k2p3q4r5s6t7u8v9w0x",
      "patient_name": "Jane Doe",
      "patient_age": 30,
      "patient_gender": "female",
      "doctor_name": "Dr. Smith",
      "test_date": "2024-01-15",
      "overall_status": "attention",
      "created_at": "2024-01-15T10:30:00Z"
    }
  ],
  "total": 42,
  "page": 1,
  "per_page": 10
}</code></pre>
                    </div>

                    {{-- Run panel --}}
                    <div id="runner-list-reports" class="border border-indigo-200 rounded-xl overflow-hidden">
                        <div class="flex items-center gap-3 px-4 py-3 bg-indigo-50 border-b border-indigo-200">
                            <span class="text-xs font-bold text-indigo-600 uppercase tracking-wide">Try it</span>
                            <code class="text-xs font-mono text-gray-500 flex-1">GET /api/reports</code>
                            <button data-run-btn class="text-xs bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white px-4 py-1.5 rounded-lg font-semibold transition">
                                <span data-run-label>▶ Run</span>
                            </button>
                        </div>
                        <div class="px-4 py-3 border-b border-indigo-100 bg-white grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs text-gray-500 mb-1 font-medium">page <span class="text-gray-400 font-normal">(integer, default 1)</span></label>
                                <input type="number" data-field="page" value="1" min="1" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-indigo-300">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1 font-medium">per_page <span class="text-gray-400 font-normal">(integer, 1–100)</span></label>
                                <input type="number" data-field="per_page" value="10" min="1" max="100" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-indigo-300">
                            </div>
                        </div>
                        <div data-result style="display:none" class="px-4 py-3">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Response</span>
                                <span data-status class="text-xs font-mono font-bold px-2 py-0.5 rounded"></span>
                                <button onclick="copyCode(this)" class="ml-auto text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-2 py-1 rounded transition">Copy</button>
                            </div>
                            <pre class="bg-gray-900 text-green-400 text-xs rounded-lg p-3 overflow-x-auto max-h-72"><code data-output></code></pre>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ═══════════════════════════════ GET /reports/{id} ══ --}}
            <section id="get-report" class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden scroll-mt-6">
                <div class="flex flex-wrap items-center gap-3 px-6 py-4 border-b border-gray-100">
                    <span class="text-sm font-bold bg-blue-100 text-blue-700 px-2.5 py-1 rounded-lg">GET</span>
                    <code class="text-base font-mono font-semibold text-gray-800">/api/reports/{'{id}'}</code>
                    <span class="ml-auto text-sm text-gray-500">Retrieve a single report</span>
                </div>
                <div class="px-6 py-5 space-y-5">
                    <p class="text-gray-600 text-sm">Returns the full report including all test result details, per-marker status, and clinical interpretation text.</p>

                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Path Parameters</p>
                        <table class="w-full text-sm border border-gray-100 rounded-lg overflow-hidden">
                            <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                            <tr><th class="text-left px-4 py-2">Param</th><th class="text-left px-4 py-2">Type</th><th class="text-left px-4 py-2">Required</th><th class="text-left px-4 py-2">Description</th></tr>
                            </thead>
                            <tbody>
                            <tr><td class="px-4 py-2 font-mono text-gray-800">id</td><td class="px-4 py-2 text-gray-500">string</td><td class="px-4 py-2"><span class="bg-red-100 text-red-700 text-xs px-2 py-0.5 rounded-full">required</span></td><td class="px-4 py-2 text-gray-600">Report unique ID</td></tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Code tabs --}}
                    <div data-tab-group>
                        <div class="flex gap-1 mb-2">
                            <button data-tab="curl" class="text-xs px-3 py-1.5 rounded-lg font-mono transition bg-gray-800 text-white">curl</button>
                            <button data-tab="php"  class="text-xs px-3 py-1.5 rounded-lg font-mono transition bg-gray-100 text-gray-600 hover:bg-gray-200">PHP</button>
                            <button data-tab="js"   class="text-xs px-3 py-1.5 rounded-lg font-mono transition bg-gray-100 text-gray-600 hover:bg-gray-200">JavaScript</button>
                            <button onclick="copyCode(this)" class="ml-auto text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-2 py-1 rounded transition">Copy</button>
                        </div>
                        <div data-tab-panel="curl">
                            <pre class="bg-gray-900 text-yellow-300 text-xs rounded-lg p-4 overflow-x-auto"><code>curl -s "{{ config('app.url') }}/api/reports/REPORT_ID"</code></pre>
                        </div>
                        <div data-tab-panel="php" style="display:none">
                        <pre class="bg-gray-900 text-yellow-300 text-xs rounded-lg p-4 overflow-x-auto"><code>$id       = 'REPORT_ID';
$response = file_get_contents('{{ config('app.url') }}/api/reports/' . $id);
$report   = json_decode($response, true);

echo $report['patient_name'] . ' — ' . $report['overall_status'] . PHP_EOL;
foreach ($report['test_results'] as $key => $result) {
    echo $result['label'] . ': ' . $result['value'] . ' ' . $result['unit']
       . ' (' . $result['status'] . ')' . PHP_EOL;
}</code></pre>
                        </div>
                        <div data-tab-panel="js" style="display:none">
                        <pre class="bg-gray-900 text-yellow-300 text-xs rounded-lg p-4 overflow-x-auto"><code>const id     = 'REPORT_ID';
const res    = await fetch(`{{ config('app.url') }}/api/reports/${id}`);
const report = await res.json();

console.log(report.patient_name, report.overall_status);
Object.entries(report.test_results).forEach(([key, r]) => {
    console.log(`${r.label}: ${r.value} ${r.unit} (${r.status})`);
});</code></pre>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Response 200</p>
                            <button onclick="copyCode(this)" class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-2 py-1 rounded transition">Copy</button>
                        </div>
                        <pre class="bg-gray-900 text-green-400 text-xs rounded-lg p-4 overflow-x-auto"><code>{
  "id": "01hx9k2p3q4r5s6t7u8v9w0x",
  "patient_name": "Jane Doe",
  "patient_age": 30,
  "patient_gender": "female",
  "doctor_name": "Dr. Smith",
  "test_date": "2024-01-15",
  "notes": "Fasting sample",
  "overall_status": "attention",
  "test_results": {
    "hemoglobin": {
      "label": "Hemoglobin", "value": 11.2, "unit": "g/dL",
      "min": 12.0, "max": 15.5, "status": "low",
      "interpretation": "Below normal range. May indicate anemia or iron deficiency."
    },
    "wbc": {
      "label": "WBC Count", "value": 6.5, "unit": "K/µL",
      "min": 4.0, "max": 11.0, "status": "normal",
      "interpretation": "Within normal range."
    }
  },
  "created_at": "2024-01-15T10:30:00Z"
}</code></pre>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Response 404</p>
                        </div>
                        <pre class="bg-gray-900 text-red-400 text-xs rounded-lg p-4"><code>{ "error": "Report not found." }</code></pre>
                    </div>

                    {{-- Run panel --}}
                    <div id="runner-get-report" class="border border-indigo-200 rounded-xl overflow-hidden">
                        <div class="flex items-center gap-3 px-4 py-3 bg-indigo-50 border-b border-indigo-200">
                            <span class="text-xs font-bold text-indigo-600 uppercase tracking-wide">Try it</span>
                            <code class="text-xs font-mono text-gray-500 flex-1">GET /api/reports/{'{id}'}</code>
                            <button data-run-btn class="text-xs bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white px-4 py-1.5 rounded-lg font-semibold transition">
                                <span data-run-label>▶ Run</span>
                            </button>
                        </div>
                        <div class="px-4 py-3 border-b border-indigo-100 bg-white">
                            <label class="block text-xs text-gray-500 mb-1 font-medium">id <span class="bg-red-100 text-red-600 text-xs px-1.5 py-0.5 rounded-full ml-1">required</span></label>
                            <input type="text" data-field="id" placeholder="e.g. 01hx9k2p3q4r5s6t7u8v9w0x" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        </div>
                        <div data-result style="display:none" class="px-4 py-3">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Response</span>
                                <span data-status class="text-xs font-mono font-bold px-2 py-0.5 rounded"></span>
                                <button onclick="copyCode(this)" class="ml-auto text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-2 py-1 rounded transition">Copy</button>
                            </div>
                            <pre class="bg-gray-900 text-green-400 text-xs rounded-lg p-3 overflow-x-auto max-h-72"><code data-output></code></pre>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ═══════════════════════════════ POST /reports ══ --}}
            <section id="create-report" class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden scroll-mt-6">
                <div class="flex flex-wrap items-center gap-3 px-6 py-4 border-b border-gray-100">
                    <span class="text-sm font-bold bg-green-100 text-green-700 px-2.5 py-1 rounded-lg">POST</span>
                    <code class="text-base font-mono font-semibold text-gray-800">/api/reports</code>
                    <span class="ml-auto text-sm text-gray-500">Create and analyze a blood report</span>
                </div>
                <div class="px-6 py-5 space-y-5">
                    <p class="text-gray-600 text-sm">Creates a new blood report. The server analyzes all provided marker values against gender-adjusted reference ranges and computes <code class="bg-gray-100 px-1 rounded">overall_status</code>. Returns the full report on success.</p>

                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Request Body <span class="normal-case font-normal text-gray-400">(application/json)</span></p>
                        <table class="w-full text-sm border border-gray-100 rounded-lg overflow-hidden">
                            <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                            <tr><th class="text-left px-4 py-2">Field</th><th class="text-left px-4 py-2">Type</th><th class="text-left px-4 py-2">Required</th><th class="text-left px-4 py-2">Constraints</th><th class="text-left px-4 py-2">Description</th></tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                            <tr><td class="px-4 py-2 font-mono text-gray-800">patient_name</td><td class="px-4 py-2 text-gray-500">string</td><td class="px-4 py-2"><span class="bg-red-100 text-red-700 text-xs px-2 py-0.5 rounded-full">required</span></td><td class="px-4 py-2 text-gray-500">max 255</td><td class="px-4 py-2 text-gray-600">Patient full name</td></tr>
                            <tr><td class="px-4 py-2 font-mono text-gray-800">patient_gender</td><td class="px-4 py-2 text-gray-500">string</td><td class="px-4 py-2"><span class="bg-red-100 text-red-700 text-xs px-2 py-0.5 rounded-full">required</span></td><td class="px-4 py-2 text-gray-500 font-mono text-xs">male|female|other</td><td class="px-4 py-2 text-gray-600">Used to select gender-specific ranges</td></tr>
                            <tr><td class="px-4 py-2 font-mono text-gray-800">test_date</td><td class="px-4 py-2 text-gray-500">string</td><td class="px-4 py-2"><span class="bg-red-100 text-red-700 text-xs px-2 py-0.5 rounded-full">required</span></td><td class="px-4 py-2 text-gray-500">YYYY-MM-DD</td><td class="px-4 py-2 text-gray-600">Date test was performed</td></tr>
                            <tr><td class="px-4 py-2 font-mono text-gray-800">patient_age</td><td class="px-4 py-2 text-gray-500">integer</td><td class="px-4 py-2"><span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded-full">optional</span></td><td class="px-4 py-2 text-gray-500">1–120</td><td class="px-4 py-2 text-gray-600">Patient age in years</td></tr>
                            <tr><td class="px-4 py-2 font-mono text-gray-800">doctor_name</td><td class="px-4 py-2 text-gray-500">string</td><td class="px-4 py-2"><span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded-full">optional</span></td><td class="px-4 py-2 text-gray-500">max 255</td><td class="px-4 py-2 text-gray-600">Ordering doctor name</td></tr>
                            <tr><td class="px-4 py-2 font-mono text-gray-800">notes</td><td class="px-4 py-2 text-gray-500">string</td><td class="px-4 py-2"><span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded-full">optional</span></td><td class="px-4 py-2 text-gray-500">max 1000</td><td class="px-4 py-2 text-gray-600">Clinical notes</td></tr>
                            <tr class="bg-blue-50/40"><td class="px-4 py-2 font-mono text-blue-800">[marker_key]</td><td class="px-4 py-2 text-gray-500">number</td><td class="px-4 py-2"><span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded-full">optional</span></td><td class="px-4 py-2 text-gray-500">numeric</td><td class="px-4 py-2 text-gray-600">Any key from <a href="#ranges" class="text-red-600 underline">GET /ranges</a> — e.g. <code>hemoglobin</code>, <code>wbc</code>, <code>glucose</code></td></tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Code tabs --}}
                    <div data-tab-group>
                        <div class="flex gap-1 mb-2">
                            <button data-tab="curl" class="text-xs px-3 py-1.5 rounded-lg font-mono transition bg-gray-800 text-white">curl</button>
                            <button data-tab="php"  class="text-xs px-3 py-1.5 rounded-lg font-mono transition bg-gray-100 text-gray-600 hover:bg-gray-200">PHP</button>
                            <button data-tab="js"   class="text-xs px-3 py-1.5 rounded-lg font-mono transition bg-gray-100 text-gray-600 hover:bg-gray-200">JavaScript</button>
                            <button onclick="copyCode(this)" class="ml-auto text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-2 py-1 rounded transition">Copy</button>
                        </div>
                        <div data-tab-panel="curl">
                        <pre class="bg-gray-900 text-yellow-300 text-xs rounded-lg p-4 overflow-x-auto"><code>curl -s -X POST {{ config('app.url') }}/api/reports \
  -H "Content-Type: application/json" \
  -d '{
    "patient_name": "Jane Doe",
    "patient_age": 30,
    "patient_gender": "female",
    "doctor_name": "Dr. Smith",
    "test_date": "2024-01-15",
    "notes": "Fasting sample",
    "hemoglobin": 11.2,
    "wbc": 6.5,
    "platelets": 220,
    "glucose": 95,
    "total_cholesterol": 195
  }'</code></pre>
                        </div>
                        <div data-tab-panel="php" style="display:none">
                        <pre class="bg-gray-900 text-yellow-300 text-xs rounded-lg p-4 overflow-x-auto"><code>$body = json_encode([
    'patient_name'      => 'Jane Doe',
    'patient_age'       => 30,
    'patient_gender'    => 'female',
    'doctor_name'       => 'Dr. Smith',
    'test_date'         => '2024-01-15',
    'notes'             => 'Fasting sample',
    'hemoglobin'        => 11.2,
    'wbc'               => 6.5,
    'platelets'         => 220,
    'glucose'           => 95,
    'total_cholesterol' => 195,
]);

$ctx = stream_context_create([
    'http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/json\r\nContent-Length: " . strlen($body),
        'content' => $body,
    ],
]);

$response = json_decode(file_get_contents('{{ config('app.url') }}/api/reports', false, $ctx), true);
echo $response['id'] . ' — ' . $response['overall_status'];</code></pre>
                        </div>
                        <div data-tab-panel="js" style="display:none">
                        <pre class="bg-gray-900 text-yellow-300 text-xs rounded-lg p-4 overflow-x-auto"><code>const res = await fetch('{{ config('app.url') }}/api/reports', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
        patient_name:      'Jane Doe',
        patient_age:       30,
        patient_gender:    'female',
        doctor_name:       'Dr. Smith',
        test_date:         '2024-01-15',
        notes:             'Fasting sample',
        hemoglobin:        11.2,
        wbc:               6.5,
        platelets:         220,
        glucose:           95,
        total_cholesterol: 195,
    }),
});
const report = await res.json();
console.log(report.id, report.overall_status);</code></pre>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Response 201 — Created</p>
                            <button onclick="copyCode(this)" class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-2 py-1 rounded transition">Copy</button>
                        </div>
                        <pre class="bg-gray-900 text-green-400 text-xs rounded-lg p-4 overflow-x-auto"><code>{
  "id": "01hx9k2p3q4r5s6t7u8v9w0x",
  "patient_name": "Jane Doe",
  "patient_age": 30,
  "patient_gender": "female",
  "doctor_name": "Dr. Smith",
  "test_date": "2024-01-15",
  "notes": "Fasting sample",
  "overall_status": "attention",
  "test_results": {
    "hemoglobin": {
      "label": "Hemoglobin", "value": 11.2, "unit": "g/dL",
      "min": 12.0, "max": 15.5, "status": "low",
      "interpretation": "Below normal range. May indicate anemia or iron deficiency."
    },
    "wbc": {
      "label": "WBC Count", "value": 6.5, "unit": "K/µL",
      "min": 4.0, "max": 11.0, "status": "normal",
      "interpretation": "Within normal range."
    }
  },
  "created_at": "2024-01-15T10:30:00Z"
}</code></pre>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Response 422 — Validation Error</p>
                        </div>
                        <pre class="bg-gray-900 text-red-400 text-xs rounded-lg p-4 overflow-x-auto"><code>{
  "message": "The patient name field is required. (and 1 more error)",
  "errors": {
    "patient_name":   ["The patient name field is required."],
    "patient_gender": ["The selected patient gender is invalid."]
  }
}</code></pre>
                    </div>

                    <div class="flex flex-wrap gap-3 text-sm">
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full font-medium">normal — all markers in range</span>
                        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full font-medium">attention — one or more high/low</span>
                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full font-medium">critical — severely abnormal marker</span>
                    </div>

                    {{-- Run panel --}}
                    <div id="runner-create-report" class="border border-indigo-200 rounded-xl overflow-hidden">
                        <div class="flex items-center gap-3 px-4 py-3 bg-indigo-50 border-b border-indigo-200">
                            <span class="text-xs font-bold text-indigo-600 uppercase tracking-wide">Try it</span>
                            <code class="text-xs font-mono text-gray-500 flex-1">POST /api/reports</code>
                            <button data-run-btn class="text-xs bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white px-4 py-1.5 rounded-lg font-semibold transition">
                                <span data-run-label>▶ Run</span>
                            </button>
                        </div>
                        <div class="px-4 py-4 border-b border-indigo-100 bg-white space-y-4">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Patient Info</p>
                            <div class="grid sm:grid-cols-2 gap-3">
                                @foreach([
                                    ['patient_name',   'text',   'Patient Name',   'Jane Doe',   true],
                                    ['patient_gender', 'select', 'Gender',          '',          true],
                                    ['test_date',      'date',   'Test Date',       '',           true],
                                    ['patient_age',    'number', 'Age',             '30',         false],
                                    ['doctor_name',    'text',   'Doctor Name',     'Dr. Smith',  false],
                                    ['notes',          'text',   'Notes',           '',           false],
                                ] as [$field, $type, $label, $placeholder, $required])
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1 font-medium">
                                            {{ $label }}
                                            @if($required)<span class="bg-red-100 text-red-600 text-xs px-1.5 py-0.5 rounded-full ml-1">required</span>@else<span class="text-gray-400 font-normal ml-1">optional</span>@endif
                                        </label>
                                        @if($type === 'select')
                                            <select data-field="{{ $field }}" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                                                <option value="">Select gender…</option>
                                                <option value="male">male</option>
                                                <option value="female">female</option>
                                                <option value="other">other</option>
                                            </select>
                                        @else
                                            <input type="{{ $type }}" data-field="{{ $field }}" value="{{ $placeholder }}" placeholder="{{ $placeholder }}" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-indigo-300">
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide pt-2">Blood Markers <span class="normal-case font-normal text-gray-400">— leave blank to omit</span></p>
                            <div class="grid sm:grid-cols-3 gap-3">
                                @foreach([
                                    ['hemoglobin','Hemoglobin','g/dL','11.2'],
                                    ['wbc','WBC','K/µL','6.5'],
                                    ['rbc','RBC','M/µL',''],
                                    ['platelets','Platelets','K/µL','220'],
                                    ['hematocrit','Hematocrit','%',''],
                                    ['mcv','MCV','fL',''],
                                    ['mch','MCH','pg',''],
                                    ['mchc','MCHC','g/dL',''],
                                    ['glucose','Glucose','mg/dL','95'],
                                    ['hba1c','HbA1c','%',''],
                                    ['total_cholesterol','Cholesterol','mg/dL',''],
                                    ['ldl','LDL','mg/dL',''],
                                    ['hdl','HDL','mg/dL',''],
                                    ['triglycerides','Triglycerides','mg/dL',''],
                                    ['creatinine','Creatinine','mg/dL',''],
                                    ['bun','BUN','mg/dL',''],
                                    ['uric_acid','Uric Acid','mg/dL',''],
                                    ['sgpt','SGPT/ALT','U/L',''],
                                    ['sgot','SGOT/AST','U/L',''],
                                    ['bilirubin','Bilirubin','mg/dL',''],
                                    ['albumin','Albumin','g/dL',''],
                                    ['tsh','TSH','mIU/L',''],
                                    ['vitamin_d','Vitamin D','ng/mL',''],
                                    ['vitamin_b12','Vitamin B12','pg/mL',''],
                                    ['iron','Iron','µg/dL',''],
                                    ['calcium','Calcium','mg/dL',''],
                                    ['sodium','Sodium','mEq/L',''],
                                    ['potassium','Potassium','mEq/L',''],
                                ] as [$key, $label, $unit, $default])
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1 font-medium">{{ $label }} <span class="text-gray-400 font-normal font-mono">{{ $unit }}</span></label>
                                        <input type="number" step="any" data-field="{{ $key }}" value="{{ $default }}" placeholder="—" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-indigo-300">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div data-result style="display:none" class="px-4 py-3">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Response</span>
                                <span data-status class="text-xs font-mono font-bold px-2 py-0.5 rounded"></span>
                                <button onclick="copyCode(this)" class="ml-auto text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-2 py-1 rounded transition">Copy</button>
                            </div>
                            <pre class="bg-gray-900 text-green-400 text-xs rounded-lg p-3 overflow-x-auto max-h-80"><code data-output></code></pre>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ═══════════════════════════════ POST /reports/extract ══ --}}
            <section id="extract" class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden scroll-mt-6">
                <div class="flex flex-wrap items-center gap-3 px-6 py-4 border-b border-gray-100">
                    <span class="text-sm font-bold bg-green-100 text-green-700 px-2.5 py-1 rounded-lg">POST</span>
                    <code class="text-base font-mono font-semibold text-gray-800">/api/reports/extract</code>
                    <span class="ml-auto text-sm text-gray-500">OCR — extract values from a PDF or image</span>
                </div>
                <div class="px-6 py-5 space-y-5">
                    <p class="text-gray-600 text-sm">Uploads a blood report file, runs OCR, and returns extracted marker values. <strong>No report is saved.</strong> Use the returned data to call <a href="#create-report" class="text-red-600 underline">POST /api/reports</a>. The file is deleted from the server immediately after processing.</p>

                    <div class="bg-amber-50 border border-amber-200 rounded-lg px-4 py-3 text-sm text-amber-800">
                        <strong>Important:</strong> Use <code>multipart/form-data</code>, not <code>application/json</code>. Do not manually set the <code>Content-Type</code> header when using the browser's FormData API.
                    </div>

                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Request Body <span class="normal-case font-normal text-gray-400">(multipart/form-data)</span></p>
                        <table class="w-full text-sm border border-gray-100 rounded-lg overflow-hidden">
                            <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                            <tr><th class="text-left px-4 py-2">Field</th><th class="text-left px-4 py-2">Type</th><th class="text-left px-4 py-2">Required</th><th class="text-left px-4 py-2">Constraints</th><th class="text-left px-4 py-2">Description</th></tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                            <tr><td class="px-4 py-2 font-mono text-gray-800">report_file</td><td class="px-4 py-2 text-gray-500">file</td><td class="px-4 py-2"><span class="bg-red-100 text-red-700 text-xs px-2 py-0.5 rounded-full">required</span></td><td class="px-4 py-2 text-gray-500 text-xs">pdf, jpg, jpeg, png, webp · max 10 MB</td><td class="px-4 py-2 text-gray-600">Blood report file to extract values from</td></tr>
                            <tr><td class="px-4 py-2 font-mono text-gray-800">patient_name</td><td class="px-4 py-2 text-gray-500">string</td><td class="px-4 py-2"><span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded-full">optional</span></td><td class="px-4 py-2 text-gray-500 text-xs">max 255</td><td class="px-4 py-2 text-gray-600">Patient full name (passed through to response)</td></tr>
                            <tr><td class="px-4 py-2 font-mono text-gray-800">patient_age</td><td class="px-4 py-2 text-gray-500">integer</td><td class="px-4 py-2"><span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded-full">optional</span></td><td class="px-4 py-2 text-gray-500 text-xs">1–120</td><td class="px-4 py-2 text-gray-600">Patient age in years (passed through to response)</td></tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Code tabs --}}
                    <div data-tab-group>
                        <div class="flex gap-1 mb-2">
                            <button data-tab="curl" class="text-xs px-3 py-1.5 rounded-lg font-mono transition bg-gray-800 text-white">curl</button>
                            <button data-tab="php"  class="text-xs px-3 py-1.5 rounded-lg font-mono transition bg-gray-100 text-gray-600 hover:bg-gray-200">PHP</button>
                            <button data-tab="js"   class="text-xs px-3 py-1.5 rounded-lg font-mono transition bg-gray-100 text-gray-600 hover:bg-gray-200">JavaScript</button>
                            <button onclick="copyCode(this)" class="ml-auto text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-2 py-1 rounded transition">Copy</button>
                        </div>
                        <div data-tab-panel="curl">
                        <pre class="bg-gray-900 text-yellow-300 text-xs rounded-lg p-4 overflow-x-auto"><code>curl -s -X POST {{ config('app.url') }}/api/reports/extract \
  -F "report_file=@/path/to/blood-report.pdf" \
  -F "patient_name=Jane Doe" \
  -F "patient_age=30"</code></pre>
                        </div>
                        <div data-tab-panel="php" style="display:none">
                        <pre class="bg-gray-900 text-yellow-300 text-xs rounded-lg p-4 overflow-x-auto"><code>// Using cURL extension (recommended for file uploads)
$ch = curl_init('{{ config('app.url') }}/api/reports/extract');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => [
        'report_file'  => new CURLFile('/path/to/blood-report.pdf', 'application/pdf'),
        'patient_name' => 'Jane Doe',
        'patient_age'  => 30,
    ],
]);
$response  = curl_exec($ch);
curl_close($ch);
$data      = json_decode($response, true);
$extracted = $data['extracted'];</code></pre>
                        </div>
                        <div data-tab-panel="js" style="display:none">
                        <pre class="bg-gray-900 text-yellow-300 text-xs rounded-lg p-4 overflow-x-auto"><code>const form = new FormData();
form.append('report_file', fileInput.files[0]);
form.append('patient_name', 'Jane Doe');
form.append('patient_age', 30);

// Do NOT set Content-Type header — browser sets it with the boundary automatically
const res = await fetch('{{ config('app.url') }}/api/reports/extract', {
    method: 'POST',
    body: form,
});
const { success, extracted, patient_name, patient_age } = await res.json();
if (success) {
    console.log('Patient:', patient_name, 'Age:', patient_age);
    console.log('Extracted markers:', extracted);
} else {
    console.warn('No values could be detected — ask user to enter manually.');
}</code></pre>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Response 200 — Values Found</p>
                            <button onclick="copyCode(this)" class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-2 py-1 rounded transition">Copy</button>
                        </div>
                        <pre class="bg-gray-900 text-green-400 text-xs rounded-lg p-4 overflow-x-auto"><code>{
  "success": true,
  "patient_name": "Jane Doe",
  "patient_age": 30,
  "extracted": {
    "hemoglobin": 13.5,
    "wbc": 7.2,
    "platelets": 180,
    "glucose": 92
  }
}</code></pre>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Response 200 — Nothing Detected</p>
                        </div>
                        <pre class="bg-gray-900 text-green-400 text-xs rounded-lg p-4"><code>{ "success": false, "patient_name": "Jane Doe", "patient_age": 30, "extracted": {} }</code></pre>
                        <p class="text-xs text-gray-400 mt-1.5">Always check <code class="bg-gray-100 px-1 rounded">success</code> — OCR returns 200 even when no values are found.</p>
                    </div>

                    {{-- Run panel --}}
                    <div id="runner-extract" class="border border-indigo-200 rounded-xl overflow-hidden">
                        <div class="flex items-center gap-3 px-4 py-3 bg-indigo-50 border-b border-indigo-200">
                            <span class="text-xs font-bold text-indigo-600 uppercase tracking-wide">Try it</span>
                            <code class="text-xs font-mono text-gray-500 flex-1">POST /api/reports/extract</code>
                            <button data-run-btn class="text-xs bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white px-4 py-1.5 rounded-lg font-semibold transition">
                                <span data-run-label>▶ Run</span>
                            </button>
                        </div>
                        <div class="px-4 py-3 border-b border-indigo-100 bg-white space-y-3">
                            <div>
                                <label class="block text-xs text-gray-500 mb-1 font-medium">report_file <span class="bg-red-100 text-red-600 text-xs px-1.5 py-0.5 rounded-full ml-1">required</span> <span class="text-gray-400 font-normal">· pdf, jpg, jpeg, png, webp · max 10 MB</span></label>
                                <input type="file" data-field="report_file" accept=".pdf,.jpg,.jpeg,.png,.webp" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                            </div>
                            <div class="grid sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1 font-medium">patient_name <span class="text-gray-400 font-normal">optional</span></label>
                                    <input type="text" data-field="patient_name" placeholder="e.g. Jane Doe" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-indigo-300">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1 font-medium">patient_age <span class="text-gray-400 font-normal">optional · 1–120</span></label>
                                    <input type="number" data-field="patient_age" min="1" max="120" placeholder="e.g. 30" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-indigo-300">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1 font-medium">patient_gender <span class="text-gray-400 font-normal">optional</span></label>
                                    <select data-field="patient_gender" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-indigo-300">
                                        <option value="">— select —</option>
                                        <option value="male">male</option>
                                        <option value="female">female</option>
                                        <option value="other">other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div data-result style="display:none" class="px-4 py-3">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Response</span>
                                <span data-status class="text-xs font-mono font-bold px-2 py-0.5 rounded"></span>
                                <button onclick="copyCode(this)" class="ml-auto text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-2 py-1 rounded transition">Copy</button>
                            </div>
                            <pre class="bg-gray-900 text-green-400 text-xs rounded-lg p-3 overflow-x-auto max-h-72"><code data-output></code></pre>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ═══════════════════════════════ DELETE /reports/{id} ══ --}}
            <section id="delete-report" class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden scroll-mt-6">
                <div class="flex flex-wrap items-center gap-3 px-6 py-4 border-b border-gray-100">
                    <span class="text-sm font-bold bg-red-100 text-red-700 px-2.5 py-1 rounded-lg">DELETE</span>
                    <code class="text-base font-mono font-semibold text-gray-800">/api/reports/{'{id}'}</code>
                    <span class="ml-auto text-sm text-gray-500">Permanently delete a report</span>
                </div>
                <div class="px-6 py-5 space-y-5">
                    <p class="text-gray-600 text-sm">Permanently deletes a report by ID. This action is <strong>irreversible</strong> — all test result data is removed.</p>

                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Path Parameters</p>
                        <table class="w-full text-sm border border-gray-100 rounded-lg overflow-hidden">
                            <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                            <tr><th class="text-left px-4 py-2">Param</th><th class="text-left px-4 py-2">Type</th><th class="text-left px-4 py-2">Required</th><th class="text-left px-4 py-2">Description</th></tr>
                            </thead>
                            <tbody>
                            <tr><td class="px-4 py-2 font-mono text-gray-800">id</td><td class="px-4 py-2 text-gray-500">string</td><td class="px-4 py-2"><span class="bg-red-100 text-red-700 text-xs px-2 py-0.5 rounded-full">required</span></td><td class="px-4 py-2 text-gray-600">The report's unique ID</td></tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Code tabs --}}
                    <div data-tab-group>
                        <div class="flex gap-1 mb-2">
                            <button data-tab="curl" class="text-xs px-3 py-1.5 rounded-lg font-mono transition bg-gray-800 text-white">curl</button>
                            <button data-tab="php"  class="text-xs px-3 py-1.5 rounded-lg font-mono transition bg-gray-100 text-gray-600 hover:bg-gray-200">PHP</button>
                            <button data-tab="js"   class="text-xs px-3 py-1.5 rounded-lg font-mono transition bg-gray-100 text-gray-600 hover:bg-gray-200">JavaScript</button>
                            <button onclick="copyCode(this)" class="ml-auto text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-2 py-1 rounded transition">Copy</button>
                        </div>
                        <div data-tab-panel="curl">
                            <pre class="bg-gray-900 text-yellow-300 text-xs rounded-lg p-4 overflow-x-auto"><code>curl -s -X DELETE "{{ config('app.url') }}/api/reports/REPORT_ID"</code></pre>
                        </div>
                        <div data-tab-panel="php" style="display:none">
                        <pre class="bg-gray-900 text-yellow-300 text-xs rounded-lg p-4 overflow-x-auto"><code>$id = 'REPORT_ID';
$ch = curl_init('{{ config('app.url') }}/api/reports/' . $id);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST  => 'DELETE',
]);
$response = json_decode(curl_exec($ch), true);
curl_close($ch);
echo $response['message'];</code></pre>
                        </div>
                        <div data-tab-panel="js" style="display:none">
                        <pre class="bg-gray-900 text-yellow-300 text-xs rounded-lg p-4 overflow-x-auto"><code>const id  = 'REPORT_ID';
const res = await fetch(`{{ config('app.url') }}/api/reports/${id}`, {
    method: 'DELETE',
});
const data = await res.json();
console.log(data.message); // "Report deleted."</code></pre>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Response 200</p>
                        </div>
                        <pre class="bg-gray-900 text-green-400 text-xs rounded-lg p-4"><code>{ "message": "Report deleted." }</code></pre>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Response 404</p>
                        <pre class="bg-gray-900 text-red-400 text-xs rounded-lg p-4"><code>{ "error": "Report not found." }</code></pre>
                    </div>

                    {{-- Run panel --}}
                    <div id="runner-delete-report" class="border border-red-200 rounded-xl overflow-hidden">
                        <div class="flex items-center gap-3 px-4 py-3 bg-red-50 border-b border-red-200">
                            <span class="text-xs font-bold text-red-600 uppercase tracking-wide">Try it</span>
                            <code class="text-xs font-mono text-gray-500 flex-1">DELETE /api/reports/{'{id}'}</code>
                            <button data-run-btn class="text-xs bg-red-600 hover:bg-red-700 disabled:opacity-50 text-white px-4 py-1.5 rounded-lg font-semibold transition">
                                <span data-run-label>▶ Run</span>
                            </button>
                        </div>
                        <div class="px-4 py-3 border-b border-red-100 bg-white">
                            <label class="block text-xs text-gray-500 mb-1 font-medium">id <span class="bg-red-100 text-red-600 text-xs px-1.5 py-0.5 rounded-full ml-1">required</span></label>
                            <input type="text" data-field="id" placeholder="e.g. 01hx9k2p3q4r5s6t7u8v9w0x" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-red-300">
                            <p class="text-xs text-red-500 mt-1">⚠ Deletion is permanent and cannot be undone.</p>
                        </div>
                        <div data-result style="display:none" class="px-4 py-3">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Response</span>
                                <span data-status class="text-xs font-mono font-bold px-2 py-0.5 rounded"></span>
                            </div>
                            <pre class="bg-gray-900 text-green-400 text-xs rounded-lg p-3 overflow-x-auto"><code data-output></code></pre>
                        </div>
                    </div>
                </div>
            </section>

            {{-- All Markers --}}
            <section id="marker-table" class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden scroll-mt-6">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h2 class="font-semibold text-gray-800">All Supported Markers</h2>
                    <p class="text-sm text-gray-500 mt-0.5">Complete key list for <code class="bg-white border border-gray-200 px-1 rounded text-xs">POST /api/reports</code>. Ranges marked ♂/♀ are gender-specific.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600 text-xs uppercase border-b border-gray-100">
                        <tr><th class="text-left px-4 py-2">Key</th><th class="text-left px-4 py-2">Label</th><th class="text-left px-4 py-2">Unit</th><th class="text-left px-4 py-2">Normal Range</th><th class="text-left px-4 py-2">Group</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                        @foreach([
                            ['hemoglobin','Hemoglobin','g/dL','13.5–17.5 ♂ / 12.0–15.5 ♀','CBC'],
                            ['rbc','RBC Count','M/µL','4.5–5.9 ♂ / 4.0–5.2 ♀','CBC'],
                            ['wbc','WBC Count','K/µL','4.0–11.0','CBC'],
                            ['platelets','Platelets','K/µL','150–400','CBC'],
                            ['hematocrit','Hematocrit','%','41–53 ♂ / 36–46 ♀','CBC'],
                            ['mcv','MCV','fL','80–100','CBC'],
                            ['mch','MCH','pg','27–33','CBC'],
                            ['mchc','MCHC','g/dL','32–36','CBC'],
                            ['total_cholesterol','Total Cholesterol','mg/dL','< 200','Lipid'],
                            ['ldl','LDL Cholesterol','mg/dL','< 100','Lipid'],
                            ['hdl','HDL Cholesterol','mg/dL','> 40 ♂ / > 50 ♀','Lipid'],
                            ['triglycerides','Triglycerides','mg/dL','< 150','Lipid'],
                            ['glucose','Fasting Glucose','mg/dL','70–99','Metabolic'],
                            ['hba1c','HbA1c','%','< 5.7','Metabolic'],
                            ['creatinine','Creatinine','mg/dL','0.7–1.3 ♂ / 0.5–1.1 ♀','Metabolic'],
                            ['bun','BUN','mg/dL','7–20','Metabolic'],
                            ['uric_acid','Uric Acid','mg/dL','3.4–7.0 ♂ / 2.4–6.0 ♀','Metabolic'],
                            ['sgpt','SGPT (ALT)','U/L','7–56','Liver'],
                            ['sgot','SGOT (AST)','U/L','10–40','Liver'],
                            ['bilirubin','Total Bilirubin','mg/dL','0.2–1.2','Liver'],
                            ['albumin','Albumin','g/dL','3.5–5.0','Liver'],
                            ['tsh','TSH','mIU/L','0.4–4.0','Thyroid'],
                            ['vitamin_d','Vitamin D','ng/mL','30–100','Vitamins'],
                            ['vitamin_b12','Vitamin B12','pg/mL','200–900','Vitamins'],
                            ['iron','Serum Iron','µg/dL','60–170 ♂ / 50–170 ♀','Minerals'],
                            ['calcium','Calcium','mg/dL','8.5–10.5','Minerals'],
                            ['sodium','Sodium','mEq/L','136–145','Minerals'],
                            ['potassium','Potassium','mEq/L','3.5–5.0','Minerals'],
                        ] as [$key, $label, $unit, $range, $group])
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 font-mono text-gray-800 text-xs">{{ $key }}</td>
                                <td class="px-4 py-2 text-gray-700">{{ $label }}</td>
                                <td class="px-4 py-2 text-gray-500 font-mono text-xs">{{ $unit }}</td>
                                <td class="px-4 py-2 text-gray-600 text-xs">{{ $range }}</td>
                                <td class="px-4 py-2">
                                <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                    @if($group==='CBC') bg-purple-100 text-purple-700
                                    @elseif($group==='Lipid') bg-orange-100 text-orange-700
                                    @elseif($group==='Metabolic') bg-blue-100 text-blue-700
                                    @elseif($group==='Liver') bg-amber-100 text-amber-700
                                    @elseif($group==='Thyroid') bg-pink-100 text-pink-700
                                    @elseif($group==='Vitamins') bg-green-100 text-green-700
                                    @else bg-gray-100 text-gray-600
                                    @endif">{{ $group }}</span>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Status Codes --}}
            <section id="status-codes" class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden scroll-mt-6">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h2 class="font-semibold text-gray-800">HTTP Status Codes</h2>
                </div>
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600 text-xs uppercase border-b border-gray-100">
                    <tr><th class="text-left px-4 py-2">Code</th><th class="text-left px-4 py-2">Status</th><th class="text-left px-4 py-2">When</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                    <tr><td class="px-4 py-3"><span class="font-mono font-bold text-green-700 bg-green-50 px-2 py-0.5 rounded">200</span></td><td class="px-4 py-3 text-gray-700">OK</td><td class="px-4 py-3 text-gray-500">Successful GET, DELETE, or extract</td></tr>
                    <tr><td class="px-4 py-3"><span class="font-mono font-bold text-green-700 bg-green-50 px-2 py-0.5 rounded">201</span></td><td class="px-4 py-3 text-gray-700">Created</td><td class="px-4 py-3 text-gray-500">Report successfully created via POST /api/reports</td></tr>
                    <tr><td class="px-4 py-3"><span class="font-mono font-bold text-red-700 bg-red-50 px-2 py-0.5 rounded">404</span></td><td class="px-4 py-3 text-gray-700">Not Found</td><td class="px-4 py-3 text-gray-500">Report ID does not exist</td></tr>
                    <tr><td class="px-4 py-3"><span class="font-mono font-bold text-red-700 bg-red-50 px-2 py-0.5 rounded">422</span></td><td class="px-4 py-3 text-gray-700">Unprocessable Entity</td><td class="px-4 py-3 text-gray-500">Validation failed — check the <code>errors</code> object for per-field details</td></tr>
                    <tr><td class="px-4 py-3"><span class="font-mono font-bold text-red-700 bg-red-50 px-2 py-0.5 rounded">500</span></td><td class="px-4 py-3 text-gray-700">Server Error</td><td class="px-4 py-3 text-gray-500">Unexpected server-side error</td></tr>
                    </tbody>
                </table>
            </section>

        </div>
    </div>

    <script>
        // ── Utility ──────────────────────────────────────────────────────────────

        function copyCode(btn) {
            const wrapper = btn.closest('div');
            const pre = wrapper.nextElementSibling?.querySelector('code') ?? wrapper.querySelector('code');
            if (!pre) return;
            const text = pre.textContent.trim();
            const flash = () => {
                const orig = btn.textContent;
                btn.textContent = 'Copied!';
                btn.classList.add('bg-green-100', 'text-green-700');
                setTimeout(() => { btn.textContent = orig; btn.classList.remove('bg-green-100', 'text-green-700'); }, 1500);
            };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(flash);
            } else {
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.focus();
                ta.select();
                try { document.execCommand('copy'); flash(); } catch (_) {}
                document.body.removeChild(ta);
            }
        }

        function showResult(panel, status, data) {
            const resultDiv  = panel.querySelector('[data-result]');
            const statusBadge = panel.querySelector('[data-status]');
            const outputCode = panel.querySelector('[data-output]');
            outputCode.textContent = JSON.stringify(data, null, 2);
            statusBadge.textContent = status;
            statusBadge.className = 'text-xs font-mono font-bold px-2 py-0.5 rounded ' +
                (status >= 200 && status < 300 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700');
            resultDiv.style.display = '';
        }

        function setLoading(panel, loading, loadingText) {
            const btn   = panel.querySelector('[data-run-btn]');
            const label = panel.querySelector('[data-run-label]');
            btn.disabled = loading;
            label.textContent = loading ? (loadingText || 'Running…') : '▶ Run';
        }

        // ── Tab groups ────────────────────────────────────────────────────────────

        document.querySelectorAll('[data-tab-group]').forEach(group => {
            const buttons = group.querySelectorAll('[data-tab]');
            const panels  = group.querySelectorAll('[data-tab-panel]');

            function activate(tab) {
                buttons.forEach(btn => {
                    const active = btn.dataset.tab === tab;
                    btn.classList.toggle('bg-gray-800', active);
                    btn.classList.toggle('text-white', active);
                    btn.classList.toggle('bg-gray-100', !active);
                    btn.classList.toggle('text-gray-600', !active);
                });
                panels.forEach(p => {
                    p.style.display = p.dataset.tabPanel === tab ? '' : 'none';
                });
            }

            buttons.forEach(btn => btn.addEventListener('click', () => activate(btn.dataset.tab)));
        });

        // ── Runner: GET /ranges ───────────────────────────────────────────────────

        (function () {
            const panel = document.getElementById('runner-ranges');
            panel.querySelector('[data-run-btn]').addEventListener('click', () => {
                setLoading(panel, true);
                fetch('{{ config('app.url') }}/api/ranges')
                    .then(r => r.json().then(d => showResult(panel, r.status, d)))
                    .finally(() => setLoading(panel, false));
            });
        })();

        // ── Runner: GET /reports ──────────────────────────────────────────────────

        (function () {
            const panel = document.getElementById('runner-list-reports');
            panel.querySelector('[data-run-btn]').addEventListener('click', () => {
                const page     = panel.querySelector('[data-field="page"]').value || 1;
                const per_page = panel.querySelector('[data-field="per_page"]').value || 10;
                setLoading(panel, true);
                fetch(`{{ config('app.url') }}/api/reports?page=${page}&per_page=${per_page}`)
                    .then(r => r.json().then(d => showResult(panel, r.status, d)))
                    .finally(() => setLoading(panel, false));
            });
        })();

        // ── Runner: GET /reports/{id} ─────────────────────────────────────────────

        (function () {
            const panel  = document.getElementById('runner-get-report');
            const idInput = panel.querySelector('[data-field="id"]');
            const btn    = panel.querySelector('[data-run-btn]');

            function syncDisabled() {
                btn.disabled = !idInput.value.trim();
            }
            idInput.addEventListener('input', syncDisabled);
            syncDisabled();

            btn.addEventListener('click', () => {
                const id = idInput.value.trim();
                if (!id) return;
                setLoading(panel, true);
                fetch(`{{ config('app.url') }}/api/reports/${id}`)
                    .then(r => r.json().then(d => showResult(panel, r.status, d)))
                    .finally(() => setLoading(panel, false));
            });
        })();

        // ── Runner: POST /reports ─────────────────────────────────────────────────

        (function () {
            const panel = document.getElementById('runner-create-report');
            const numFields = new Set([
                'patient_age','hemoglobin','rbc','wbc','platelets','hematocrit','mcv','mch','mchc',
                'total_cholesterol','ldl','hdl','triglycerides','glucose','hba1c','creatinine','bun',
                'uric_acid','sgpt','sgot','bilirubin','albumin','tsh','vitamin_d','vitamin_b12',
                'iron','calcium','sodium','potassium'
            ]);

            panel.querySelector('[data-run-btn]').addEventListener('click', () => {
                const body = {};
                panel.querySelectorAll('[data-field]').forEach(el => {
                    const key = el.dataset.field;
                    const val = el.value;
                    if (val === '' || val === null) return;
                    body[key] = numFields.has(key) ? parseFloat(val) : val;
                });

                setLoading(panel, true);
                fetch('{{ config('app.url') }}/api/reports', {
                    method:  'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body:    JSON.stringify(body),
                })
                    .then(r => r.json().then(d => showResult(panel, r.status, d)))
                    .finally(() => setLoading(panel, false));
            });
        })();

        // ── Runner: POST /reports/extract ─────────────────────────────────────────

        (function () {
            const panel   = document.getElementById('runner-extract');
            const fileInput = panel.querySelector('[data-field="report_file"]');
            const btn     = panel.querySelector('[data-run-btn]');

            function syncDisabled() {
                btn.disabled = !fileInput.files.length;
            }
            fileInput.addEventListener('change', syncDisabled);
            syncDisabled();

            btn.addEventListener('click', () => {
                if (!fileInput.files.length) return;
                const form = new FormData();
                form.append('report_file', fileInput.files[0]);
                ['patient_name', 'patient_age', 'patient_gender'].forEach(key => {
                    const el  = panel.querySelector(`[data-field="${key}"]`);
                    if (el && el.value) form.append(key, el.value);
                });

                setLoading(panel, true);
                fetch('{{ config('app.url') }}/api/reports/extract', { method: 'POST', body: form })
                    .then(r => r.json().then(d => showResult(panel, r.status, d)))
                    .finally(() => setLoading(panel, false));
            });
        })();

        // ── Runner: DELETE /reports/{id} ──────────────────────────────────────────

        (function () {
            const panel   = document.getElementById('runner-delete-report');
            const idInput = panel.querySelector('[data-field="id"]');
            const btn     = panel.querySelector('[data-run-btn]');

            function syncDisabled() {
                btn.disabled = !idInput.value.trim();
            }
            idInput.addEventListener('input', syncDisabled);
            syncDisabled();

            btn.addEventListener('click', () => {
                const id = idInput.value.trim();
                if (!id) return;
                if (!confirm('Delete report ' + id + '? This cannot be undone.')) return;
                setLoading(panel, true, 'Deleting…');
                fetch(`{{ config('app.url') }}/api/reports/${id}`, { method: 'DELETE' })
                    .then(r => r.json().then(d => showResult(panel, r.status, d)))
                    .finally(() => setLoading(panel, false));
            });
        })();

        // ── Scroll spy ────────────────────────────────────────────────────────────

        const sections = document.querySelectorAll('section[id], #overview');
        const navLinks = document.querySelectorAll('.nav-link');
        const observer = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    navLinks.forEach(l => {
                        const active = l.dataset.section === e.target.id;
                        l.classList.toggle('bg-red-50', active);
                        l.classList.toggle('text-red-700', active);
                        l.classList.toggle('text-gray-700', !active);
                    });
                }
            });
        }, { rootMargin: '-20% 0px -70% 0px' });
        sections.forEach(s => observer.observe(s));
    </script>
@endsection
