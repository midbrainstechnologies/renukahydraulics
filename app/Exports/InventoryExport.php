<?php

namespace App\Exports;

use App\Models\Part;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InventoryExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
   public function collection()
    {
        // Select only the needed columns for performance
        return Part::select(
            'size',          // Brand Name
            'number',        // Part Number
            'name',          // Part Name
            'base_price',
            'cost_price',
            'selling_price',
            'hs_code',
            'gst_details',
            'shelf_number',
            'availability',
            'remarks'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Brand Name',
            'Part Number',
            'Part Name',
            'Base Price',
            'Cost Price',
            'Selling Price',
            'HSN Code',
            'GST Details',
            'Shelf Number',
            'Availability',
            'Remarks',
        ];
    }

    public function map($part): array
    {
        return [
            $part->size ?? '-',
            $part->number ?? '-',
            $part->name ?? '-',
            number_format((float) ($part->base_price ?? 0), 2, '.', ''),
            number_format((float) ($part->cost_price ?? 0), 2, '.', ''),
            number_format((float) ($part->selling_price ?? 0), 2, '.', ''),
            $part->hs_code ?? '-',
            $part->gst_details ?? '-',
            $part->shelf_number ?? '-',
            $part->availability ?? '-',
            $part->remarks ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header row style
        $sheet->getStyle('A1:K1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'], // white text
                'size' => 12,
            ],
            'fill' => [
                'fillType' => 'solid',
                'color' => ['rgb' => '17a2b8'], // dark gray (Bootstrap table-dark)
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center',
            ],
        ]);

        // Optional: auto-size all columns
        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return [];
    }
}
