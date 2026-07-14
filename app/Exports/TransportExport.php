<?php

namespace App\Exports;

use App\Models\Transport;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransportExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return Transport::select('id', 'vehicle_details', 'transport_name', 'party_name', 'phone', 'address', 'state', 'city', 'pincode', 'from_to')
            ->get()
            ->map(function ($transport) {

                return [
                    'Id' => $transport->id,
                    'Vehicle Details' => $transport->vehicle_details,
                    'Transport Name' => $transport->transport_name,
                    'Party Name' => $transport->party_name,
                    'Phone' => $transport->phone,
                    'Address' => $transport->address,
                    'State' => $transport->state,
                    'City' => $transport->city,
                    'Pincode' => $transport->pincode,
                    'From - To' => $transport->from_to,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Id',
            'Vehicle Details',
            'Transport Name',
            'Party Name',
            'Phone',
            'Address',
            'State',
            'City',
            'Pincode',
            'From - To',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header style
        $sheet->getStyle('A1:J1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12,
            ],
            'fill' => [
                'fillType' => 'solid',
                'color' => ['rgb' => '17a2b8'], // teal color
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
