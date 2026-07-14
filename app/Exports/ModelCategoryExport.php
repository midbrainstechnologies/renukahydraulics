<?php

namespace App\Exports;

use App\Models\Part;
use App\Models\Models;
use App\Models\PartImage;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class ModelCategoryExport implements FromCollection, WithHeadings, WithStyles, WithDrawings, WithEvents
{
    protected $brands;
    protected $parts;

    public function __construct($brands = [])
    {
        $this->brands = $brands ?? [];
    }

    public function collection()
    {
        if (empty($this->brands)) return collect();

        // Convert selected brand names to model IDs
        $modelIds = Models::whereIn('name', $this->brands)->pluck('id')->toArray();
        if (empty($modelIds)) return collect();

        // Filter parts
        $this->parts = Part::whereNotNull('model_catagory')
            ->where(function ($q) use ($modelIds) {
                foreach ($modelIds as $id) {
                    $q->orWhereRaw("FIND_IN_SET(?, model_catagory)", [$id]);
                }
            })
            ->orderBy('name')
            ->get();

        // Map output
        return $this->parts->map(function ($part) {

            $modelName = '';
            if ($part->model_catagory) {
                $ids = explode(',', $part->model_catagory);
                $names = Models::whereIn('id', $ids)->pluck('name')->toArray();
                $modelName = implode(', ', $names);
            }

            return [
                'Brand' => $part->size,
                'Com. Part Number' => $part->number,
                'Com. Part Name' => $part->name,
                'Model Category' => $modelName,
                'Image' => '' // placeholder for drawing
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Brand',
            'Com. Part Number',
            'Com. Part Name',
            'Model Category',
            'Image'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1:E1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => 'solid', 'color' => ['rgb' => '17a2b8']],
            'alignment' => ['horizontal' => 'center'],
        ]);

        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return [];
    }

    // Correct place to modify row height
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $row = 2;
                foreach ($this->parts as $part) {
                    $sheet->getRowDimension($row)->setRowHeight(90);
                    $row++;
                }
            },
        ];
    }

    public function drawings()
    {
        $drawings = [];
        $row = 2;

        foreach ($this->parts as $part) {

            $img = PartImage::where('part_id', $part->id)->first();

            if ($img && file_exists(public_path($img->image_path))) {

                $drawing = new Drawing();
                $drawing->setName('Part Image');
                $drawing->setDescription('Part image');

                $drawing->setPath(public_path($img->image_path));
                $drawing->setHeight(80); // image height
                $drawing->setCoordinates('E' . $row);

                $drawings[] = $drawing;
            }

            $row++;
        }

        return $drawings;
    }
}
