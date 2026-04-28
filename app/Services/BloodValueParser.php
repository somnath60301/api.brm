<?php
namespace App\Services;

class BloodValueParser
{
    /**
     * All patterns: each key maps to an array of regex aliases labs use.
     * Pattern tries to match:   LABEL ... NUMBER   (with optional unit after)
     */
    private array $patterns = [
        // CBC
        'hemoglobin' => [
            'Hb', 'Hemoglobin', 'Haemoglobin', 'HGB', 'Hgb',
        ],
        'rbc' => [
            'RBC', 'Red Blood Cell', 'Red Blood Cells', 'Erythrocytes',
            'RBC Count', 'Red Cell Count',
        ],
        'wbc' => [
            'WBC', 'White Blood Cell', 'White Blood Cells', 'Leukocytes',
            'WBC Count', 'Total Leucocyte Count', 'TLC',
        ],
        'platelets' => [
            'Platelets', 'Platelet Count', 'PLT', 'Thrombocytes',
        ],
        'hematocrit' => [
            'Hematocrit', 'Haematocrit', 'HCT', 'PCV',
            'Packed Cell Volume',
        ],
        'mcv' => ['MCV', 'Mean Corpuscular Volume', 'Mean Cell Volume'],
        'mch' => ['MCH', 'Mean Corpuscular Hemoglobin', 'Mean Cell Hemoglobin'],
        'mchc' => [
            'MCHC', 'Mean Corpuscular Hemoglobin Concentration',
            'Mean Cell Hemoglobin Conc',
        ],

        // Lipid Panel
        'total_cholesterol' => [
            'Total Cholesterol', 'Cholesterol', 'Serum Cholesterol',
            'T\. Cholesterol', 'TC',
        ],
        'ldl' => [
            'LDL', 'LDL Cholesterol', 'LDL-C', 'Low Density Lipoprotein',
        ],
        'hdl' => [
            'HDL', 'HDL Cholesterol', 'HDL-C', 'High Density Lipoprotein',
        ],
        'triglycerides' => [
            'Triglycerides', 'Triglyceride', 'TG', 'TRIG', 'Triacylglycerol',
        ],

        // Metabolic
        'glucose' => [
            'Glucose', 'Fasting Glucose', 'Blood Glucose', 'FBS',
            'Fasting Blood Sugar', 'Blood Sugar', 'F\.B\.S',
        ],
        'hba1c' => [
            'HbA1c', 'Hb A1c', 'Glycated Hemoglobin', 'Glycosylated Hemoglobin',
            'A1C', 'GHb',
        ],
        'creatinine' => [
            'Creatinine', 'Serum Creatinine', 'S\.Creatinine', 'Creat',
        ],
        'bun' => [
            'BUN', 'Blood Urea Nitrogen', 'Urea Nitrogen', 'Urea',
            'Blood Urea',
        ],
        'uric_acid' => [
            'Uric Acid', 'Serum Uric Acid', 'S\.Uric Acid', 'Urate',
        ],

        // Liver
        'sgpt' => [
            'SGPT', 'ALT', 'Alanine Aminotransferase', 'Alanine Transaminase',
            'SGPT \(ALT\)', 'ALT \(SGPT\)',
        ],
        'sgot' => [
            'SGOT', 'AST', 'Aspartate Aminotransferase', 'Aspartate Transaminase',
            'SGOT \(AST\)', 'AST \(SGOT\)',
        ],
        'bilirubin' => [
            'Total Bilirubin', 'Bilirubin Total', 'Bilirubin', 'T\.Bilirubin',
            'Serum Bilirubin',
        ],
        'albumin' => [
            'Albumin', 'Serum Albumin', 'S\.Albumin',
        ],

        // Thyroid
        'tsh' => [
            'TSH', 'Thyroid Stimulating Hormone', 'Thyrotropin',
            'TSH \(Ultrasensitive\)', 'UTSH',
        ],

        // Vitamins & Minerals
        'vitamin_d' => [
            'Vitamin D', 'Vit D', 'Vitamin D3', '25-OH Vitamin D',
            '25 Hydroxy Vitamin D', '25\(OH\)D', 'Calcidiol',
        ],
        'vitamin_b12' => [
            'Vitamin B12', 'Vit B12', 'Cobalamin', 'Cyanocobalamin',
            'B12',
        ],
        'iron' => [
            'Iron', 'Serum Iron', 'S\.Iron', 'Fe',
        ],
        'calcium' => [
            'Calcium', 'Serum Calcium', 'S\.Calcium', 'Ca',
        ],
        'sodium' => [
            'Sodium', 'Serum Sodium', 'S\.Sodium', 'Na',
        ],
        'potassium' => [
            'Potassium', 'Serum Potassium', 'S\.Potassium', 'K',
        ],
    ];

    /**
     * Patient info patterns
     */
    private array $infoPatterns = [
        'patient_name' => [
            // Standard colon/dash separator — stop at 2+ spaces (column separator), digit, or newline
            '/(?:Patient(?:\'s)?\s*Name|Name\s+of\s+Patient)\s*[:\-\|]\s*([A-Za-z][A-Za-z \.]{1,50}?)(?:\s{2,}|\n|Mr\.|Mrs\.|Dr\.|\d|$)/im',
            // Column-header style: PATIENT NAME header row, value on next row, space-padded
            '/PATIENT\s*NAME[^\n]*\n\s*([A-Za-z][A-Za-z \.]{2,50}?)(?:\s{3,}|\n|$)/im',
            // Single-line header, value on next line
            '/(?:PATIENT\s*NAME|Patient\s*Name)\s*\n\s*([A-Za-z][A-Za-z \.]{2,50}?)(?:\s{2,}|\n|$)/im',
            // Reversed format (value before label): ": Lyubochka SvetkaName"
            '/:\s*([A-Za-z][A-Za-z \.]{2,40}?)Name\b/i',
            // Name without label — all-caps name often appears alone at start of header area
            // Excludes known lab test/section keywords that appear all-caps in PDFs
            '/^(?!(?:RBC|WBC|CBC|HGB|HCT|MCV|MCH|MCHC|PLT|TLC|DLC|ESR|PCV|LFT|KFT|SGPT|SGOT|TSH|T3|T4|UREA|CREATININE|SODIUM|POTASSIUM|GLUCOSE|LIPID|PROFILE|PANEL|COUNT|REPORT|RESULT|TEST|NAME|DATE|AGE|SEX|GENDER|DOCTOR|REFERRED|SAMPLE|COLLECTION|HAEMATOLOGY|HEMATOLOGY|BIOCHEMISTRY|PATHOLOGY|LABORATORY|LAB|HOSPITAL|CLINIC|CENTRE|CENTER|DIFFERENTIAL|COMPLETE|BLOOD|ABSOLUTE|TOTAL|PERIPHERAL|SMEAR|ANALYSIS|INDICES|SUMMARY|INVESTIGATION|INVESTIGATIONS)\b)([A-Z]{2,}(?:\s+[A-Z]{2,}){1,3})\s*$/m',
        ],
        'patient_age' => [
            '/(?:Age|Patient Age)\s*[:\-\|]\s*(\d{1,3})\s*(?:Yrs?|Years?)?/im',
            // "41 Y" or "42 Years" with optional trailing slash or text
            '/(\d{1,3})\s*Y(?:rs?|ears?)?\b/im',
        ],
        'patient_gender' => [
            '/(?:Sex|Gender)\s*[:\-\|]\s*(Male|Female|M|F)/im',
            // "42 Years / Male" or "Male / 41 Y" inline formats
            '/\d{1,3}\s*Y(?:rs?|ears?)?\s*[\/\|,]\s*(Male|Female)/im',
            '/(Male|Female)\s*[\/\|,]\s*\d{1,3}\s*Y/im',
        ],
        'doctor_name' => [
            '/(?:Ref(?:erring)?\s*(?:Doctor|Dr|Physician)|Doctor|Dr\.)\s*[:\-\|]\s*(?:Dr\.?\s*)?([A-Za-z\s\.]+?)(?:\n|$)/im',
            // Column-header style: REFERRING DOCTOR header, Dr. Name on next row
            '/REFERRING\s*DOCTOR[^\n]*\n[^\n]*?Dr\.?\s*([A-Za-z][A-Za-z\s\.]{2,40}?)(?:\s{2,}|\n|$)/im',
            // Single-line header, name on next line
            '/(?:REFERRING\s*DOCTOR|REF(?:ERRING)?\.?\s*DOCTOR)\s*\n\s*(?:Dr\.?\s*)?([A-Za-z][A-Za-z\s\.]{2,40}?)(?:\n|$)/im',
        ],
        'test_date' => [
            '/(?:Date|Collection Date|Sample Date|Test Date|Report Date)\s*[:\-\|]\s*(\d{1,2}[\-\/\.]\d{1,2}[\-\/\.]\d{2,4})/im',
            // Column-header style: COLLECTION DATE header, date anywhere on next row
            '/(?:COLLECTION\s*DATE|SAMPLE\s*DATE|TEST\s*DATE|REPORT\s*DATE)[^\n]*\n[^\n]*?(\d{1,2}[\-\/\.]\d{1,2}[\-\/\.]\d{4})/im',
            '/(?:Date|Collection Date|Sample Date|Test Date|Report Date)\s*[:\-\|]\s*(\d{1,2}\s+(?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\s+\d{2,4})/im',
            // Month-name format: "20-Feb-2023" or "Collected on : 20-Feb-2023"
            '/(?:Collected\s+on|Collection\s+Date|Sample\s+Date|Test\s+Date)\s*[:\-\|]?\s*(\d{1,2}[\-\/](?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*[\-\/]\d{4})/im',
            // Last resort: first dd-mm-yyyy or dd-Mon-yyyy in document
            '/\b(\d{1,2}[\-\/](?:\d{2}|Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*[\-\/]\d{4})\b/im',
        ],
    ];

    /**
     * Parse extracted text and return structured data
     */
    public function parse(string $text): array
    {
        $data = [];

        // Extract patient info
        foreach ($this->infoPatterns as $field => $patterns) {
            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $text, $m)) {
                    $val = trim($m[1]);

                    if ($field === 'patient_gender') {
                        $val = strtolower($val);
                        $val = in_array($val, ['m', 'male'])   ? 'male'
                            : (in_array($val, ['f', 'female']) ? 'female' : 'other');
                    }

                    if ($field === 'test_date') {
                        $val = $this->normalizeDate($val);
                    }

                    if ($field === 'patient_name') {
                        $val = $this->cleanName($val);
                    }

                    if (!empty($val)) {
                        $data[$field] = $val;
                        break;
                    }
                }
            }
        }

        // Pre-split lines once for Strategy 4
        $lines = explode("\n", $text);

        // Extract numeric blood values — four strategies in priority order
        foreach ($this->patterns as $key => $aliases) {
            if (isset($data[$key])) continue;

            // Strategy 1 (space-padded PDF columns): ALIAS ... 3+ spaces ... NUMBER
            // Handles DomPDF/pdfparser output where columns are space-padded, not tab-separated.
            // [^\n\r]{0,80}? lazily skips parenthetical text e.g. "(Hb / HGB)" or "(TLC)"
            foreach ($aliases as $alias) {
                $p = '/(?:^|[\n\r])[^\n\r]{0,60}' . $alias . '[^\n\r]{0,80}?\s{3,}(\d{1,5}(?:\.\d{1,3})?)/im';
                if (preg_match($p, $text, $m) && ($val = (float) $m[1]) > 0 && $val < 100000) {
                    $data[$key] = $val;
                    break;
                }
            }
            if (isset($data[$key])) continue;

            // Strategy 2 (colon/pipe separator): ALIAS : NUMBER or ALIAS | NUMBER
            foreach ($aliases as $alias) {
                $p = '/(?:^|[\n\r])[^\n\r]{0,60}' . $alias . '\s*[:\|]\s*(\d{1,5}(?:\.\d{1,3})?)/im';
                if (preg_match($p, $text, $m) && ($val = (float) $m[1]) > 0 && $val < 100000) {
                    $data[$key] = $val;
                    break;
                }
            }
            if (isset($data[$key])) continue;

            // Strategy 3 (original fallback): handles simple "ALIAS VALUE" with optional separator
            foreach ($aliases as $alias) {
                $p = '/(?:^|[\n\r])[\s\S]{0,40}' . $alias . '\s*[:\|\-]?\s*(\d{1,5}(?:\.\d{1,3})?)/im';
                if (preg_match($p, $text, $m) && ($val = (float) $m[1]) > 0 && $val < 100000) {
                    $data[$key] = $val;
                    break;
                }
            }
            if (isset($data[$key])) continue;

            // Strategy 4 (next-line scan): value appears 1-8 lines below the test name,
            // after a method name line. Handles Sterling Accuris / similar multi-line formats.
            // e.g. "Hemoglobin\tg/dL\t13.0-16.5\nColorimetric 14.5"
            //      "Cholesterol\t...\nBorderline...\nMethod\n189.0"
            foreach ($aliases as $alias) {
                $val = $this->scanNextLines($lines, $alias);
                if ($val !== null) {
                    $data[$key] = $val;
                    break;
                }
            }
        }

        return $data;
    }

    // ─── Helpers ────────────────────────────────────────────────────────────

    /**
     * Strategy 4: Scan up to 10 lines after the line containing $alias.
     * Handles lab formats where the value appears below the test name after
     * a method description, e.g. Sterling Accuris Pathology reports.
     *
     * Accepts:
     *   - Standalone number line:       "14.5"  or  "189.0"
     *   - Method-text + value (same):   "Colorimetric 14.5"
     *   - Method concatenated:          "Electrical impedance4.79"
     * Skips reference-range lines that contain ':', '>', '<', or digit-dash-digit.
     */
    private function scanNextLines(array $lines, string $alias): ?float
    {
        $aliasQ = preg_quote($alias, '/');
        $n      = count($lines);

        for ($i = 0; $i < $n; $i++) {
            // Whole-word match: alias must be preceded/followed by non-word chars or line boundary
            if (!preg_match('/(?:^|[\s\t,\/\(])' . $aliasQ . '(?:[\s\t,\/\(\)]|$)/i', $lines[$i])) continue;

            for ($j = $i + 1; $j < min($n, $i + 11); $j++) {
                $l = trim($lines[$j]);
                if ($l === '') continue;

                // Skip lines that look like reference ranges
                if (preg_match('/[:<>]|\d\s*[-–]\s*\d/', $l)) continue;

                // Standalone number (the whole line is just a decimal/integer)
                if (preg_match('/^(\d{1,5}(?:\.\d{1,4})?)$/', $l, $m)) {
                    $v = (float) $m[1];
                    if ($v > 0 && $v < 100000) return $v;
                }

                // Method text (letters/spaces/hyphens/slashes — no operators) followed by number at end
                if (preg_match('/^[A-Za-z][A-Za-z\s\-\/\(\)]{0,80}(\d{1,5}(?:\.\d{1,4})?)$/', $l, $m)) {
                    $v = (float) $m[1];
                    if ($v > 0 && $v < 100000) return $v;
                }
            }
            break;
        }
        return null;
    }

    private function normalizeDate(string $raw): string
    {
        // Try to parse various date formats into Y-m-d
        $raw = trim($raw);

        // dd-mm-yyyy or dd/mm/yyyy or dd.mm.yyyy
        if (preg_match('/^(\d{1,2})[\-\/\.](\d{1,2})[\-\/\.](\d{4})$/', $raw, $m)) {
            return $m[3] . '-' . str_pad($m[2], 2, '0', STR_PAD_LEFT) . '-' . str_pad($m[1], 2, '0', STR_PAD_LEFT);
        }

        // dd-mm-yy
        if (preg_match('/^(\d{1,2})[\-\/\.](\d{1,2})[\-\/\.](\d{2})$/', $raw, $m)) {
            $yr = (int)$m[3] > 50 ? '19' . $m[3] : '20' . $m[3];
            return $yr . '-' . str_pad($m[2], 2, '0', STR_PAD_LEFT) . '-' . str_pad($m[1], 2, '0', STR_PAD_LEFT);
        }

        // dd Mon yyyy  e.g. "15 Jan 2024"
        try {
            return \Carbon\Carbon::parse($raw)->format('Y-m-d');
        } catch (\Exception $e) {
            return date('Y-m-d');
        }
    }

    private function cleanName(string $name): string
    {
        // Remove titles
        $name = preg_replace('/\b(Mr|Mrs|Ms|Dr|Prof)\.?\s*/i', '', $name);
        // Remove anything after a word that looks like a field label (Age, Sex, Gender, D.O.B, Ref)
        $name = preg_replace('/\s+(Age|Sex|Gender|D\.?O\.?B|Ref|Doctor|Sample|Date)\b.*/i', '', $name);
        // Collapse spaces and trim
        return trim(preg_replace('/\s+/', ' ', $name));
    }
}
