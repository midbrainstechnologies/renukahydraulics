<?php

namespace App\Exports;

use App\Models\LedgerEntry;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class VoucherHistoryExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $fromDate;
    protected $toDate;
    protected $customerId;
    protected $voucherNo;

    public function __construct($fromDate = null, $toDate = null, $customerId = null, $voucherNo = null)
    {
        $this->fromDate   = $fromDate;
        $this->toDate     = $toDate;
        $this->customerId = $customerId;
        $this->voucherNo  = $voucherNo;
    }

    public function collection()
    {
        $q = LedgerEntry::with('ledger');

        if ($this->fromDate) {
            $q->whereDate('date', '>=', $this->fromDate);
        }

        if ($this->toDate) {
            $q->whereDate('date', '<=', $this->toDate);
        }

        if ($this->customerId) {
            $q->where('ledger_id', $this->customerId);
        }

        if ($this->voucherNo) {
            $q->where('voucher_no', 'like', '%' . $this->voucherNo . '%');
        }

        return $q->orderByDesc('date')->get();
    }

    public function headings(): array
    {
        return [
            'Cash / Bank',
            'Voucher / Invoice No',
            'Date',
            'Party',
            'Debit',
            'Credit',
            'Balance',
            'Narration',
        ];
    }

    public function map($e): array
    {
        return [
            $e->particular,
            $e->voucher_no,
            Carbon::parse($e->date)->format('d-m-Y'),
            $e->ledger->name ?? '-',
            $e->debit > 0 ? number_format($e->debit, 2) : '',
            $e->credit > 0 ? number_format($e->credit, 2) : '',
            number_format($e->balance, 2),
            $e->narration,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1:H1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => 'solid',
                'color' => ['rgb' => '212529'],
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center',
            ],
        ]);

        // Auto width
        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return [];
    }
}
