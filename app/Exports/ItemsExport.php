<?php

namespace App\Exports;

use App\Models\Item;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;

class ItemsExport implements FromCollection, WithHeadings, WithCustomStartCell, WithEvents, ShouldAutoSize
{
    public function startCell(): string
    {
        return 'A3';
    }

    public function collection()
    {
        return Item::with('category')->get()->map(function ($item) {
            return [
                'Category' => $item->category?->name,
                'Name' => $item->name,
                'Total' => $item->total,
                'Repair' => $item->repair,
                'Lending' => $item->lending,
            ];
        });
    }

    public function headings(): array
    {
        return ['Category', 'Name', 'Total', 'Repair', 'Lending'];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet;
                $sheet->setCellValue('A1', 'Items Report');
                $sheet->setCellValue('A2', 'Generated at: ' . Carbon::now()->format('d-m-Y h:i A'));

                $sheet->mergeCells('A1:E1');
                $sheet->mergeCells('A2:E2');

                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A1:E2')->getAlignment()->setHorizontal('center');
            },
        ];
    }
}
