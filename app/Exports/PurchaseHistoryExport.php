<?php

namespace App\Exports;

use App\Models\Purchase;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class PurchaseHistoryExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    private $index = 0;
    private $fromDate;
    private $toDate;
    private $customerId;
    private $invoiceNo;
public function __construct(
    $fromDate = null,
    $toDate = null,
    $customerId = null,
    $invoiceNo = null
) {
    $this->fromDate   = $fromDate;
    $this->toDate     = $toDate;
    $this->customerId = $customerId;
    $this->invoiceNo  = $invoiceNo;
}


    public function collection()
    {
        $q = Purchase::with('supplier')->orderBy('purchase_date', 'desc');

        if ($this->fromDate) {
            $q->whereDate('purchase_date', '>=', $this->fromDate);
        }

        if ($this->toDate) {
            $q->whereDate('purchase_date', '<=', $this->toDate);
        }

        if ($this->customerId) {
            $q->where('supplier_id', $this->customerId);
        }

        if ($this->invoiceNo) {
            $q->where('invoice_no', 'like', '%' . $this->invoiceNo . '%');
        }

        return $q->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Date',
            'Day',
            'Time',
            'Invoice No',
            'Customer',
            'Mobile',
            'Total Amount',
        ];
    }

    public function map($purchase): array
    {
        $this->index++;

        return [
            $this->index,
            Carbon::parse($purchase->purchase_date)->format('d-m-Y'),
            Carbon::parse($purchase->date)->format('l'),
            Carbon::parse($purchase->created_at)->format('h:i A'),
            $purchase->invoice_no,
            $purchase->supplier->name ?? '-',
            $purchase->supplier->mobile_no ?? '-',
            number_format($purchase->total, 2),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header style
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

        // Auto-size columns
        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return [];
    }
}

