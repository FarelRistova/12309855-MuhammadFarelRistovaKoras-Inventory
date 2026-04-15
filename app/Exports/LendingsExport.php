<?php

namespace App\Exports;

use App\Models\Lending;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;

class LendingsExport implements FromCollection, WithHeadings, WithMapping, WithCustomStartCell, WithEvents, ShouldAutoSize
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
        return Lending::with(['item', 'returnedItem'])->latest()->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Item',
            'Name',
            'Total',
            'Description',
            'Date',
            'Returned',
            'Edited By',
        ];
    }

    public function map($lending): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $lending->item?->name ?? '-',
            $lending->name,
            $lending->total,
            $lending->description ?? '-',
            $lending->created_at?->locale('id')->translatedFormat('d F Y') ?? '-',
            $lending->returnedItem
                ? Carbon::parse($lending->returnedItem->return_date)->translatedFormat('d F Y')
                : 'No Returned',
            $lending->edited_by ?? '-',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet;
                $sheet->setCellValue('A1', 'Lendings Report');
                $sheet->setCellValue('A2', 'Generated at: ' . Carbon::now()->format('d-m-Y h:i A'));

                $sheet->mergeCells('A1:H1');
                $sheet->mergeCells('A2:H2');

                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A1:H2')->getAlignment()->setHorizontal('center');
            },
        ];
    }
}
