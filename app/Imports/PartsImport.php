<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use App\Models\Part;

class PartsImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {

            // Skip header
            if ($index === 0) continue;

            $number = trim($row[1] ?? '');
            $name   = trim($row[2] ?? '');

            // Skip empty required fields
            if (empty($number) || empty($name)) continue;

            // ✅ Prevent duplicate by PART NUMBER
            if (Part::where('number', $number)->exists()) {
                continue;
            }

            Part::create([
                'size'         => trim($row[0] ?? ''),
                'number'        => $number,
                'name'          => $name,

                'base_price'    => $this->cleanNumber($row[3] ?? 0),
                'cost_price'    => $this->cleanNumber($row[4] ?? 0),
                'selling_price' => $this->cleanNumber($row[5] ?? 0),
                'mrp'           => $this->cleanNumber($row[6] ?? 0),

                'hs_code'       => trim($row[7] ?? ''),

                'gst_details'   => $this->cleanGst($row[8] ?? null),
            ]);
        }
    }

    // 🔥 Remove commas like "2,414"
    private function cleanNumber($value)
    {
        return (string) str_replace(',', '', $value ?? 0);
    }

    // 🔥 Handle GST like 18, 18%, 0.18
    private function cleanGst($value)
    {
        if (!$value) return null;

        $value = str_replace('%', '', $value);

        return $value <= 1 ? $value * 100 : (int) $value;
    }
}