<?php
namespace App\Exports;

use App\Models\Ledger;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LedgerExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return Ledger::select(
                'id', 'name', 'alias', 'category', 'group_name',
                'address', 'state', 'city', 'pincode',
                'mobile_no', 'pan_it_no', 'gstin_uin'
            )
            ->get()
            ->map(function ($ledger, $index) {
                return [
                    'No'         => $index + 1,
                    'Name'       => $ledger->name,
                    'Alias'      => $ledger->alias,
                    'Category'   => $ledger->category,
                    'Group Name' => $ledger->group_name,
                    'Address'    => $ledger->address,
                    'State'      => $ledger->state,
                    'City'       => $ledger->city,
                    'Pincode'    => $ledger->pincode,
                    'Mobile'     => $ledger->mobile_no,
                    'PAN/IT'     => $ledger->pan_it_no,
                    'GSTIN/UIN'  => $ledger->gstin_uin,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'No',
            'Name',
            'Alias',
            'Category',
            'Group Name',
            'Address',
            'State',
            'City',
            'Pincode',
            'Mobile',
            'PAN/IT',
            'GSTIN/UIN',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1:L1')->applyFromArray([
            'font' => [
                'bold'  => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size'  => 12,
            ],
            'fill' => [
                'fillType' => 'solid',
                'color'    => ['rgb' => '17a2b8'],
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical'   => 'center',
            ],
        ]);

        $sheet->getStyle('A:L')->getAlignment()->setWrapText(true);

        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return [];
    }
}