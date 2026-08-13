<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    public function __construct(
        private Collection $report,
        private string $date,
    ) {}

    public function collection(): Collection
    {
        return $this->report->map(function (array $row) {
            return [
                $row['person']->full_name,
                $this->date,
                $row['status'],
                $row['attendance']
                    ? $row['attendance']->scanned_at->format('H:i:s')
                    : '-',
            ];
        });
    }

    public function headings(): array
    {
        return ['Full Name', 'Date', 'Status', 'Scan Time'];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
