<?php

namespace App\Imports;

use App\Models\Part;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow; // Ensure headings are mapped correctly
use ZipArchive;

class ExcelImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        dd($row);
        // return new Part([
        //     'name' => $row['name'],
        //     'number' => $row['number'],
        //     'size' => $row['size'],
        //     'base_price' => $row['base_price'],
        //     'cost_price' => $row['cost_price'],
        //     'selling_price' => $row['selling_price'],
        //     'availability' => $row['availability'],
        //     'supplied' => $row['supplied'],
        //     'hs_code' => $row['hs_code'],
        //     'gst_details' => $row['gst_details'],
        //     'shelf_number' => $row['shelf_number'],
        //     'measurments' => $row['measurments'],
        //     'remarks' => $row['remarks'],
        //     'model_id' => $row['model_id'],
        //     'group_id' => $row['group_id'],
        //     'images' => $row['images'],
        // ]);
    }
}
