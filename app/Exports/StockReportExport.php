<?php
namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use App\Models\PartTransaction;

class StockReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        // Load transactions with related ledger and part data
        return PartTransaction::with(['ledger', 'part'])->latest()->get();
    }

    public function headings(): array
    {
        return [
            '#',
            'Date',
            'Ledger',
            'Group',
            'Part',
            'Type',
            'Quantity',
        ];
    }

    public function map($t): array
    {
        // Determine type label
        $typeLabel = $t->type === 'in' ? 'IN' : 'OUT';

        // Determine quantity display (with +/-)
        if ($t->ledger?->group_name === 'Sundry Debtors') {
            $quantity = '-' . $t->quantity;
        } elseif ($t->ledger?->group_name === 'Sundry Creditors') {
            $quantity = '+' . $t->quantity;
        } else {
            $quantity = $t->quantity;
        }

        return [
            $t->id,
            $t->created_at ? $t->created_at->format('d-M-Y h:i A') : '-',
            $t->ledger->name ?? '-',
            $t->ledger->group_name ?? '-',
            $t->part->number ?? '-',
            $typeLabel,
            $quantity,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header row style
        $sheet->getStyle('A1:G1')->applyFromArray([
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
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return [];
    }
}
