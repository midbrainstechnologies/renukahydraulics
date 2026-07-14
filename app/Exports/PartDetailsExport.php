<?php

namespace App\Exports;

use App\Models\Part;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PartDetailsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Part::query();

        if (!empty($this->filters['model_id'])) {
            $query->where('model_id', $this->filters['model_id']);
        }

        if (!empty($this->filters['group_id'])) {
            $query->where('group_id', $this->filters['group_id']);
        }

        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('number', 'like', "%{$search}%");
            });
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Sl No.',
            'Description',
            'Part No.',
            'Quantity',
            'Rate',
            'Per',
            'HSN Code',
            'GST',
            'Amount',
        ];
    }

    public function map($part): array
    {
        static $sl = 0;
        $sl++;

        $unit = match ($part->type) {
            "1" => 'pcs',
            "2" => 'mtr',
            "3" => 'ltr',
            default => '-',
        };

        $stockDisplay = !empty($part->stock)
            ? number_format((float)$part->stock, 2, '.', '') . ' ' . $unit
            : '-';

        $rate = number_format((float)($part->selling_price ?? 0), 2, '.', '');
        $amount = (!empty($part->stock) && !empty($part->selling_price))
            ? number_format((float)$part->stock * (float)$part->selling_price, 2, '.', '')
            : '-';

        return [
            $sl,
            $part->name ?? '-',
            $part->number ?? '-',
            $stockDisplay,
            $rate,
            $unit,
            $part->hs_code ?? '-',
            $part->gst ?? '-',
            $amount,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header row style
        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'], // white text
                'size' => 11,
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
        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return [];
    }
}
