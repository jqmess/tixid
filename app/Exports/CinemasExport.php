<?php

namespace App\Exports;

use App\Models\Cinema;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class CinemaExport implements FromCollection, WithMapping, WithHeadings
{
    private $rowNumber = 0;

    /**
     * Ambil semua data cinema
     */
    public function collection()
    {
        return Cinema::all();
    }

    /**
     * Header kolom di file Excel
     */
    public function headings(): array
    {
        return ['No', 'Nama Cinema', 'Lokasi'];
    }

    /**
     * Mapping setiap baris data
     */
    public function map($cinema): array
    {
        return [
            ++$this->rowNumber,
            $cinema->name,
            $cinema->location,
        ];
    }
}
