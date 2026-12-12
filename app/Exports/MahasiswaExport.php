<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
// use Maatwebsite\Excel\Concerns\WithFreezePane;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MahasiswaExport extends DefaultValueBinder implements FromQuery, ShouldAutoSize, WithColumnFormatting, WithCustomValueBinder,
    // WithFreezePane,
    WithHeadings, WithMapping, WithStyles, WithTitle
{
    use Exportable;

    private int $nomor = 0;

    public function query(): Builder
    {
        return Mahasiswa::query()
            ->with('user')
            ->orderBy('nim');
    }

    public function headings(): array
    {
        return [
            'No',
            'NIM',
            'Nama',
            'Email',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'No. Telepon',
            'Alamat',
        ];
    }

    public function map(mixed $mahasiswa): array
    {
        return [
            ++$this->nomor,
            $mahasiswa->nim,
            $mahasiswa->user->name ?? '-',
            $mahasiswa->user->email ?? '-',
            $mahasiswa->tempat_lahir,
            $mahasiswa->tgl_lahir
                ? Date::dateTimeToExcel(Carbon::parse($mahasiswa->tgl_lahir))
                : null,
            $mahasiswa->j_kel,
            $mahasiswa->no_telp,
            $mahasiswa->alamat,
        ];
    }

    public function bindValue(Cell $cell, mixed $value): bool
    {
        if ($cell->getColumn() === 'B') {
            $cell->setValueExplicit((string) $value, DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_TEXT,
            'F' => 'dd-mm-yyyy',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => 'E5E7EB'],
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Data Mahasiswa';
    }

    // public function freezePane(): string
    // {
    //     return 'A2';
    // }
}
