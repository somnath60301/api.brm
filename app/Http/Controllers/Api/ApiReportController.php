<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BloodAnalysisService;
use App\Services\BloodValueParser;
use App\Services\OcrExtractService;
use App\Services\ReportStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApiReportController extends Controller
{

    public function __construct(
        private BloodAnalysisService $analyser,
        private ReportStorageService $storage,
        private OcrExtractService    $ocr,
        private BloodValueParser     $parser
    ) {}


    public function ranges(): JsonResponse
    {
        return response()->json($this->analyser->getRanges());
    }

    public function extract(Request $request): JsonResponse
    {
        $request->validate([
            'report_file'    => 'required|file|mimes:pdf,jpg,jpeg,png,webp|max:10240',
            'patient_name'   => 'nullable|string|max:255',
            'patient_age'    => 'nullable|integer|min:1|max:120',
            'patient_gender' => 'nullable|in:male,female,other',
            'doctor_name'    => 'nullable|string|max:255',
            'test_date'      => 'nullable|date',
            'notes'          => 'nullable|string|max:1000',
            'save'           => 'nullable|boolean',
        ]);

        $file     = $request->file('report_file');
        $ext      = strtolower($file->getClientOriginalExtension());
        $fileType = $ext === 'pdf' ? 'pdf' : 'image';

        $tmpPath = $file->store('tmp', 'local');
        $absPath = Storage::disk('local')->path($tmpPath);

        try {
            $rawText   = $this->ocr->extractText($absPath, $fileType);
            $extracted = $this->parser->parse($rawText);
        } catch (\Exception $e) {
            $extracted = [];
        } finally {
            Storage::disk('local')->delete($tmpPath);
        }

        if ($request->filled('patient_name'))   $extracted['patient_name']   = $request->patient_name;
        if ($request->filled('patient_age'))    $extracted['patient_age']    = (int) $request->patient_age;
        if ($request->filled('patient_gender')) $extracted['patient_gender'] = $request->patient_gender;
        if ($request->filled('doctor_name'))    $extracted['doctor_name']    = $request->doctor_name;
        if ($request->filled('test_date'))      $extracted['test_date']      = $request->test_date;
        if ($request->filled('notes'))          $extracted['notes']          = $request->notes;

        $shouldSave = filter_var($request->input('save', 'true'), FILTER_VALIDATE_BOOLEAN);

        $report = null;
        if ($shouldSave && !empty($extracted)) {
            $patientName   = $extracted['patient_name']   ?? 'Unknown';
            $patientGender = $extracted['patient_gender'] ?? 'other';
            $testDate      = $extracted['test_date']      ?? now()->toDateString();

            $skip    = ['patient_name','patient_age','patient_gender','doctor_name','test_date','notes'];
            $markers = array_diff_key($extracted, array_flip($skip));
            $results = $this->analyser->analyze($markers, $patientGender);

            $report = $this->storage->save([
                'patient_name'   => $patientName,
                'patient_age'    => $extracted['patient_age'] ?? null,
                'patient_gender' => $patientGender,
                'doctor_name'    => $extracted['doctor_name'] ?? null,
                'test_date'      => $testDate,
                'notes'          => $extracted['notes'] ?? null,
                'test_results'   => $results,
                'overall_status' => $this->analyser->overallStatus($results),
            ]);
        }

        $response = [
            'extracted' => $extracted,
            'success'   => !empty($extracted),
        ];

        if ($report !== null) {
            $response['report'] = $report;
        }

        return response()->json($response, $report ? 201 : 200);
    }

    public function reports(Request $request): JsonResponse
    {
        $page      = max(1, (int) $request->get('page', 1));
        $perPage   = max(1, min(100, (int) $request->get('per_page', 10)));
        $paginated = $this->storage->paginate($page, $perPage);

        return response()->json($paginated);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'patient_name'   => 'required|string|max:255',
            'patient_age'    => 'nullable|integer|min:1|max:120',
            'patient_gender' => 'required|in:male,female,other',
            'doctor_name'    => 'nullable|string|max:255',
            'test_date'      => 'required|date',
            'notes'          => 'nullable|string|max:1000',
        ]);

        $skip    = ['patient_name','patient_age','patient_gender','doctor_name','test_date','notes'];
        $inputs  = array_diff_key($request->all(), array_flip($skip));
        $results = $this->analyser->analyze($inputs, $request->patient_gender);

        $report = $this->storage->save([
            'patient_name'   => $request->patient_name,
            'patient_age'    => $request->patient_age,
            'patient_gender' => $request->patient_gender,
            'doctor_name'    => $request->doctor_name,
            'test_date'      => $request->test_date,
            'notes'          => $request->notes,
            'test_results'   => $results,
            'overall_status' => $this->analyser->overallStatus($results),
        ]);

        return response()->json($report, 201);
    }

    public function show(string $id): JsonResponse
    {
        $report = $this->storage->find($id);

        if (!$report) {
            return response()->json(['error' => 'Report not found.'], 404);
        }

        return response()->json($report);
    }

    public function destroy(string $id): JsonResponse
    {
        if (!$this->storage->find($id)) {
            return response()->json(['error' => 'Report not found.'], 404);
        }

        $this->storage->delete($id);

        return response()->json(['message' => 'Report deleted.']);
    }
}
