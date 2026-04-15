<?php

namespace App\Exports;

use App\Models\User;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;

class UsersExport implements FromCollection, WithHeadings, WithMapping, WithCustomStartCell, WithEvents, ShouldAutoSize
{
    private int $rowNumber = 0;

    public function startCell(): string
    {
        return 'A3';
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return User::latest()->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Name',
            'Email',
            'Role',
            'Date',
        ];
    }

    public function map($user): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $user->name,
            $user->email,
            ucfirst($user->role),
            $user->created_at ? Carbon::parse($user->created_at)->translatedFormat('d F Y') : '-',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet;
                $sheet->setCellValue('A1', 'Users Report');
                $sheet->setCellValue('A2', 'Generated at: ' . Carbon::now()->format('d-m-Y h:i A'));

                $sheet->mergeCells('A1:E1');
                $sheet->mergeCells('A2:E2');

                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A1:E2')->getAlignment()->setHorizontal('center');
            },
        ];
    }
}
