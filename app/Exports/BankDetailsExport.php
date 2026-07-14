<?php

namespace App\Exports;

use App\Models\BankDetails;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BankDetailsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    private $index = 0;

    public function collection()
    {
        return BankDetails::orderBy('id', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Account Name',
            'Phone',
            'Pan/IT No.',
            'GST/UIN No.',
            'Bank Name',
            'Account No.',
            'IFSC',
            'City',
            'State',
            'Pincode',
        ];
    }

    public function map($bank_detail): array
    {
        $this->index++;

        return [
            $this->index,
            $bank_detail->acc_name ?? '-',
            $bank_detail->phone ?? '-',
            $bank_detail->pan_it_no ?? '-',
            $bank_detail->gstin_uin ?? '-',
            $bank_detail->bank_name ?? '-',
            $bank_detail->account_no ?? '-',
            $bank_detail->ifsc ?? '-',
            $bank_detail->bank_city ?? '-',
            $bank_detail->bank_state ?? '-',
            $bank_detail->bank_pincode ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header style
        $sheet->getStyle('A1:K1')->applyFromArray([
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

        // Enable text wrapping for multiline cells
        $sheet->getStyle('A:K')->getAlignment()->setWrapText(true);

        // Auto-size all columns
        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return [];
    }
}
