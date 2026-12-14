<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * One export class for all three reports. $laporan comes from LaporanService::bangun().
 * Return types are written out because Laravel Excel 4 enforces them.
 */
class LaporanExport implements FromArray, WithHeadings, WithTitle, WithStyles, WithColumnFormatting, ShouldAutoSize
{
    public function __construct(private array $laporan)
    {
    }

    public function array(): array
    {
        $baris = $this->laporan['baris'];

        if ($this->laporan['ringkasan']) {
            $baris[] = [];
            $baris[] = ['RINGKASAN'];

            foreach ($this->laporan['ringkasan'] as $r) {
                $baris[] = [$r['label'], $r['nilai']];
            }
        }

        return $baris;
    }

    public function headings(): array
    {
        return array_column($this->laporan['kolom'], 'label');
    }

    public function title(): string
    {
        return $this->laporan['judul'];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }

    // Thousands separator on the Rupiah columns
    public function columnFormats(): array
    {
        $format = [];

        foreach ($this->laporan['kolom'] as $i => $kolom) {
            if (in_array($kolom['tipe'], ['rupiah', 'angka'], true)) {
                $format[Coordinate::stringFromColumnIndex($i + 1)] = '#,##0';
            }
        }

        return $format;
    }
}
