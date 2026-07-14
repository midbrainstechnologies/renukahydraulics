<?php

namespace App\Exports;

use App\Models\Models;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ModelsExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return Models::select('id', 'name', 'number')
            ->get()
            ->map(function ($model) {

                return [
                    'Model ID' => $model->id,
                    'Model Number' => $model->name,
                    'Model Name' => $model->number,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Model ID',
            'Model Number',
            'Model Name',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header style
        $sheet->getStyle('A1:C1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12,
            ],
            'fill' => [
                'fillType' => 'solid',
                'color' => ['rgb' => '17a2b8'], // Same teal color as your reference
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center',
            ],
        ]);

        // Enable text wrapping
        $sheet->getStyle('A:C')->getAlignment()->setWrapText(true);

        // Auto-size columns
        foreach (range('A', 'C') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return [];
    }
}
