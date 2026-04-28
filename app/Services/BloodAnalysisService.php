<?php
namespace App\Services;

class BloodAnalysisService
{
    private array $ranges = [
        // CBC
        'hemoglobin'        => ['m'=>['min'=>13.5,'max'=>17.5],'f'=>['min'=>12.0,'max'=>15.5],'unit'=>'g/dL',  'label'=>'Hemoglobin'],
        'rbc'               => ['m'=>['min'=>4.5, 'max'=>5.9], 'f'=>['min'=>4.0, 'max'=>5.2], 'unit'=>'M/µL', 'label'=>'RBC Count'],
        'wbc'               => ['min'=>4.0,  'max'=>11.0,  'unit'=>'K/µL',  'label'=>'WBC Count'],
        'platelets'         => ['min'=>150,  'max'=>400,   'unit'=>'K/µL',  'label'=>'Platelets'],
        'hematocrit'        => ['m'=>['min'=>41,'max'=>53], 'f'=>['min'=>36,'max'=>46], 'unit'=>'%','label'=>'Hematocrit'],
        'mcv'               => ['min'=>80,   'max'=>100,   'unit'=>'fL',    'label'=>'MCV'],
        'mch'               => ['min'=>27,   'max'=>33,    'unit'=>'pg',    'label'=>'MCH'],
        'mchc'              => ['min'=>32,   'max'=>36,    'unit'=>'g/dL',  'label'=>'MCHC'],
        // Lipid
        'total_cholesterol' => ['min'=>0,    'max'=>200,   'unit'=>'mg/dL', 'label'=>'Total Cholesterol'],
        'ldl'               => ['min'=>0,    'max'=>100,   'unit'=>'mg/dL', 'label'=>'LDL Cholesterol'],
        'hdl'               => ['m'=>['min'=>40,'max'=>999],'f'=>['min'=>50,'max'=>999],'unit'=>'mg/dL','label'=>'HDL Cholesterol'],
        'triglycerides'     => ['min'=>0,    'max'=>150,   'unit'=>'mg/dL', 'label'=>'Triglycerides'],
        // Metabolic
        'glucose'           => ['min'=>70,   'max'=>100,   'unit'=>'mg/dL', 'label'=>'Fasting Glucose'],
        'hba1c'             => ['min'=>0,    'max'=>5.7,   'unit'=>'%',     'label'=>'HbA1c'],
        'creatinine'        => ['m'=>['min'=>0.74,'max'=>1.35],'f'=>['min'=>0.59,'max'=>1.04],'unit'=>'mg/dL','label'=>'Creatinine'],
        'bun'               => ['min'=>7,    'max'=>20,    'unit'=>'mg/dL', 'label'=>'BUN'],
        'uric_acid'         => ['m'=>['min'=>3.4,'max'=>7.0],'f'=>['min'=>2.4,'max'=>6.0],'unit'=>'mg/dL','label'=>'Uric Acid'],
        // Liver
        'sgpt'              => ['min'=>0,    'max'=>40,    'unit'=>'U/L',   'label'=>'SGPT (ALT)'],
        'sgot'              => ['min'=>0,    'max'=>40,    'unit'=>'U/L',   'label'=>'SGOT (AST)'],
        'bilirubin'         => ['min'=>0,    'max'=>1.2,   'unit'=>'mg/dL', 'label'=>'Total Bilirubin'],
        'albumin'           => ['min'=>3.4,  'max'=>5.4,   'unit'=>'g/dL',  'label'=>'Albumin'],
        // Thyroid
        'tsh'               => ['min'=>0.4,  'max'=>4.0,   'unit'=>'mIU/L', 'label'=>'TSH'],
        // Vitamins
        'vitamin_d'         => ['min'=>20,   'max'=>50,    'unit'=>'ng/mL', 'label'=>'Vitamin D'],
        'vitamin_b12'       => ['min'=>200,  'max'=>900,   'unit'=>'pg/mL', 'label'=>'Vitamin B12'],
        'iron'              => ['m'=>['min'=>65,'max'=>175],'f'=>['min'=>50,'max'=>170],'unit'=>'µg/dL','label'=>'Serum Iron'],
        'calcium'           => ['min'=>8.6,  'max'=>10.2,  'unit'=>'mg/dL', 'label'=>'Calcium'],
        'sodium'            => ['min'=>136,  'max'=>145,   'unit'=>'mEq/L', 'label'=>'Sodium'],
        'potassium'         => ['min'=>3.5,  'max'=>5.0,   'unit'=>'mEq/L', 'label'=>'Potassium'],
    ];

    public function getRanges(): array { return $this->ranges; }

    public function analyze(array $inputs, string $gender): array
    {
        $results = [];
        $g = $gender === 'female' ? 'f' : 'm';

        foreach ($inputs as $key => $value) {
            if ($value === null || $value === '') continue;
            $range = $this->ranges[$key] ?? null;
            if (!$range) continue;

            $r = isset($range['m']) ? $range[$g] : $range;
            $val = (float) $value;
            $status = $this->calcStatus($val, $r['min'], $r['max']);

            $results[$key] = [
                'label'          => $range['label'],
                'value'          => $val,
                'unit'           => $range['unit'],
                'normal_range'   => $r['min'] . ' – ' . $r['max'] . ' ' . $range['unit'],
                'status'         => $status,
                'interpretation' => $this->interpret($key, $status),
            ];
        }
        return $results;
    }

    public function overallStatus(array $results): string
    {
        $statuses = array_column($results, 'status');
        if (in_array('critical', $statuses)) return 'critical';
        if (in_array('high', $statuses) || in_array('low', $statuses)) return 'attention';
        return 'normal';
    }

    private function calcStatus(float $val, float $min, float $max): string
    {
        if ($val < $min) return ($val < $min * 0.7) ? 'critical' : 'low';
        if ($val > $max) return ($val > $max * 1.5) ? 'critical' : 'high';
        return 'normal';
    }

    private function interpret(string $key, string $status): string
    {
        if ($status === 'normal') return 'Within normal limits.';
        $map = [
            'hemoglobin'        => ['low'=>'May indicate anemia.','high'=>'Possible dehydration or polycythemia.','critical'=>'Severely abnormal — consult doctor immediately.'],
            'wbc'               => ['low'=>'Low immunity — infection risk.','high'=>'Possible infection or inflammation.','critical'=>'Severely abnormal WBC — urgent review needed.'],
            'platelets'         => ['low'=>'Thrombocytopenia — bleeding risk.','high'=>'Thrombocytosis — clotting risk.','critical'=>'Critical platelet level — seek immediate care.'],
            'glucose'           => ['low'=>'Hypoglycemia — monitor diet.','high'=>'Elevated — possible pre-diabetes.','critical'=>'Critically abnormal glucose level.'],
            'hba1c'             => ['high'=>'Above 5.7% suggests pre-diabetes; above 6.5% indicates diabetes.','critical'=>'Very high — poorly controlled diabetes.'],
            'total_cholesterol' => ['high'=>'High cholesterol — dietary changes advised.','critical'=>'Very high — serious cardiovascular risk.'],
            'ldl'               => ['high'=>'High LDL — cardiovascular risk.','critical'=>'Very high LDL — urgent lifestyle changes needed.'],
            'hdl'               => ['low'=>'Low HDL — cardiovascular risk increased.'],
            'triglycerides'     => ['high'=>'High triglycerides — dietary changes recommended.','critical'=>'Very high — pancreatitis risk.'],
            'creatinine'        => ['high'=>'Elevated — possible kidney dysfunction.','critical'=>'Very high — urgent kidney evaluation needed.'],
            'sgpt'              => ['high'=>'Elevated ALT — possible liver stress.','critical'=>'Very high ALT — liver damage suspected.'],
            'sgot'              => ['high'=>'Elevated AST — liver or muscle issue.','critical'=>'Very high — urgent evaluation needed.'],
            'tsh'               => ['low'=>'Low TSH — possible hyperthyroidism.','high'=>'High TSH — possible hypothyroidism.','critical'=>'Severely abnormal TSH.'],
            'vitamin_d'         => ['low'=>'Vitamin D deficiency — supplement recommended.','critical'=>'Severe deficiency.'],
            'vitamin_b12'       => ['low'=>'B12 deficiency — may cause nerve and blood issues.','critical'=>'Severe B12 deficiency.'],
            'potassium'         => ['low'=>'Hypokalemia — muscle weakness risk.','high'=>'Hyperkalemia — heart rhythm risk.','critical'=>'Critical potassium — cardiac risk.'],
            'sodium'            => ['low'=>'Hyponatremia — possible fluid imbalance.','high'=>'Hypernatremia — dehydration risk.','critical'=>'Critical sodium level.'],
        ];
        return $map[$key][$status] ?? $map[$key]['high'] ?? "Value is $status of normal range.";
    }
}
