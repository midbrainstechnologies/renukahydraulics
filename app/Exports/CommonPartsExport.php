<?php

namespace App\Exports;

use App\Models\CommonParts;
use App\Models\Part;
use App\Models\Models;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CommonPartsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    private $rowNumber = 0;

    public function collection()
    {
        return CommonParts::latest()->get();
    }

    public function headings(): array
    {
        return [
            'No.',
            'Brand(s)',
            'Com. Part Number(s)',
            'Com. Part Name(s)',
            'Image Path(s)',
            'M-No.',
            'Model Number(s)',
            'Group Name(s)',
        ];
    }

    public function map($commonPart): array
{
    // Serial number
    $this->rowNumber++;

    $selectedParts = is_array($commonPart->parts_id)
        ? $commonPart->parts_id
        : json_decode($commonPart->parts_id, true) ?? [];

    // Related part data
    $brands = Part::whereIn('id', $selectedParts)->pluck('size')->toArray();
    $numbers = Part::whereIn('id', $selectedParts)->pluck('number')->toArray();
    $names = Part::whereIn('id', $selectedParts)->pluck('name')->toArray();

    // Image paths
    $images = json_decode($commonPart->image_path, true) ?? [];
    $imagePaths = array_map(fn($i) => url($i), $images);

    // Model & group data
    $modelGroupData = is_string($commonPart->model_id)
        ? json_decode($commonPart->model_id, true)
        : ($commonPart->model_id ?? []);

    $modelNames = [];
    $modelNumbers = [];
    $groupNames = [];

    if (!empty($modelGroupData)) {
        foreach ($modelGroupData as $modelId => $groupData) {
            $model = Models::find($modelId);
            $modelNumbers[] = $modelId;
            $modelNames[] = $model->name ?? '-';
            $groupNames[] = $groupData['group_name'] ?? '-';
        }
    }

    // Format model list as:
    // 1   R210
    // 2   JS215
   // Create numbering for M-No.
$modelNoList = [];
$modelNameList = [];
$i = 1;

foreach ($modelNames as $m) {
    $modelNoList[] = $i;   // Goes to M-No column
    $modelNameList[] = $m; // Goes to Model Number column
    $i++;
}


    $brands = Part::whereIn('id', $selectedParts)->pluck('size')->toArray();

// Create numbering for No. column based on number of sizes
$noColumnList = [];
$i = 1;
foreach ($brands as $b) {
    $noColumnList[] = $i;
    $i++;
}

return [
    implode("\n", $noColumnList) ?: '-',       // No. → 1,2,3,4 depending on sizes count
    implode("\n", $brands) ?: '-',             // Brand(s)
    implode("\n", $numbers) ?: '-',            // Part Numbers
    implode("\n", $names) ?: '-',              // Part Names
    implode("\n", $imagePaths) ?: '-',         // Image Path(s)
    implode("\n", $modelNoList) ?: '-',        // M-No
    implode("\n", $modelNameList) ?: '-',      // Model Numbers
    implode("\n", $groupNames) ?: '-',         // Group Names
];


}


    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1:H1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12,
            ],
            'fill' => [
                'fillType' => 'solid',
                'color' => ['rgb' => '17a2b8'],
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center',
            ],
        ]);

        $sheet->getStyle('A:H')->getAlignment()->setWrapText(true);

        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return [];
    }
}

