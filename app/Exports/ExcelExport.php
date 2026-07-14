<?php

namespace App\Exports;

use App\Models\Part;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ExcelExport implements FromCollection, WithHeadings, WithMapping, WithColumnFormatting, WithStyles, WithColumnWidths
{
    protected $stocks;

    public function __construct()
    {
        // ✅ preload stock once (performance fix)
        $this->stocks = DB::table('store_stocks')
            ->select('item_id', DB::raw('SUM(quantity) as total_stock'))
            ->groupBy('item_id')
            ->pluck('total_stock', 'item_id');
    }

    public function collection()
    {
        return Part::select([
            'id',
            'size',
            'name',
            'number',
            'base_price',
            'cost_price',
            'selling_price',
            'mrp',
            'hs_code',
            'gst_details',
            'shelf_number',
            'measurments',
            'remarks',
        ])
        ->orderByDesc('id')->get();
    }

    public function map($part): array
    {
        static $index = 0;
        $index++;

        $availableStock = $this->stocks[$part->id] ?? 0;

        return [
            $index,
            (string)($part->size ?? '-'),
            (string)($part->number ?? '-'),
            (string)($part->name ?? '-'),
            

            (float)($part->base_price ?? 0),
            (float)($part->cost_price ?? 0),
            (float)($part->selling_price ?? 0),
            (float)($part->mrp ?? 0),
            (float)($availableStock ?? '-'),

            (string)($part->hs_code ?? '-'), // ✅ clean fix (no apostrophe)

            (string)($part->gst_details ?? '-'),
            (string)($part->shelf_number ?? '-'),
            (string)($part->remarks ?? '-'),
            (string)($part->measurments ?? '-'),


        ];
    }

    public function headings(): array
    {
        return [
            'No',
            'Brand Name',
            'Part Number',
            'Part Name',
            'Base Price',
            'Cost Price',
            'Selling Price',
            'Mrp',
            'Available Stock',
            'HSN Code',
            'GST',
            'Shelf Number',
            'Remarks',
            'Measurements'
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 12,
            'C' => 33,
            'D' => 35,
            'E' => 12,
            'F' => 12,
            'G' => 12,
            'H' => 12,
            'I' => 8,
            'J' => 10,
            'K' => 8,
            'L' => 8,
            'M' => 20,
            'N' => 30,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'E' => NumberFormat::FORMAT_NUMBER_00,
            'F' => NumberFormat::FORMAT_NUMBER_00,
            'G' => NumberFormat::FORMAT_NUMBER_00,
            'H' => NumberFormat::FORMAT_NUMBER_00,

            'I' => NumberFormat::FORMAT_TEXT, // ✅ IMPORTANT
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header
        $sheet->getStyle('A1:N1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => 'solid',
                'color' => ['rgb' => '17a2b8'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        // HS Code force text again (extra safety)
        $sheet->getStyle('I:I')
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_TEXT);
            
        $sheet->getStyle('C:C')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('D:D')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
         $sheet->getStyle('J:J')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle('K:K')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        // Wrap text
        $sheet->getStyle('M:M')->getAlignment()->setWrapText(true);
        $sheet->getStyle('N:N')->getAlignment()->setWrapText(true);

        $sheet->getDefaultRowDimension()->setRowHeight(-1);
    }
}