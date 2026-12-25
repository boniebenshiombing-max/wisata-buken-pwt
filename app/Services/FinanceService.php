<?php

namespace App\Services;

use App\Models\FinanceEntry;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class FinanceService
{
    private const HEADERS = [
        'A' => 'Tanggal',
        'B' => 'Jenis',
        'C' => 'Sumber',
        'D' => 'Referensi',
        'E' => 'Keterangan',
        'F' => 'Metode',
        'G' => 'Nominal (Rp)',
    ];

    public function path(): string
    {
        return storage_path('app/private/keuangan/wisata-alam.xlsx');
    }

    public function exists(): bool
    {
        return File::exists($this->path());
    }

    public function record(array $data): FinanceEntry
    {
        $entry = FinanceEntry::create($data);
        $this->append($entry);

        return $entry;
    }

    public function removeFor(string $source, int $sourceId): void
    {
        $deleted = FinanceEntry::where('source', $source)->where('source_id', $sourceId)->delete();

        if ($deleted) {
            $this->rebuild();
        }
    }

    public function rebuild(): void
    {
        File::ensureDirectoryExists(dirname($this->path()));

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Keuangan');

        foreach (self::HEADERS as $column => $label) {
            $sheet->setCellValue($column.'1', $label);
        }

        $sheet->getStyle('A1:G1')->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
        $sheet->getStyle('A1:G1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FF134E4A');
        $sheet->getRowDimension(1)->setRowHeight(22);

        $row = 2;

        FinanceEntry::query()->orderBy('date')->orderBy('id')->each(function (FinanceEntry $entry) use ($sheet, &$row) {
            $sheet->setCellValue('A'.$row, $entry->date->format('d/m/Y'));
            $sheet->setCellValue('B'.$row, $entry->typeLabel());
            $sheet->setCellValue('C'.$row, $entry->sourceLabel());
            $sheet->setCellValue('D'.$row, $entry->reference);
            $sheet->setCellValue('E'.$row, $entry->description);
            $sheet->setCellValue('F'.$row, $entry->paymentLabel());
            $sheet->setCellValue('G'.$row, $entry->amount);
            $row++;
        });

        $lastRow = max(1, $row - 1);

        $sheet->getStyle('G2:G'.$lastRow)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('A2:A'.$lastRow)->getAlignment()->setHorizontal('center');
        $sheet->getColumnDimension('A')->setWidth(12);
        $sheet->getColumnDimension('B')->setWidth(14);
        $sheet->getColumnDimension('C')->setWidth(24);
        $sheet->getColumnDimension('D')->setWidth(16);
        $sheet->getColumnDimension('E')->setWidth(42);
        $sheet->getColumnDimension('F')->setWidth(12);
        $sheet->getColumnDimension('G')->setWidth(16);
        $sheet->freezePane('A2');
        $sheet->setAutoFilter('A1:G'.$lastRow);

        (new Xlsx($spreadsheet))->save($this->path());
        $spreadsheet->disconnectWorksheets();
    }

    private function append(FinanceEntry $entry): void
    {
        try {
            if (! File::exists($this->path())) {
                $this->rebuild();

                return;
            }

            $spreadsheet = IOFactory::load($this->path());
            $sheet = $spreadsheet->getActiveSheet();
            $row = $sheet->getHighestDataRow() + 1;

            $sheet->setCellValue('A'.$row, $entry->date->format('d/m/Y'));
            $sheet->setCellValue('B'.$row, $entry->typeLabel());
            $sheet->setCellValue('C'.$row, $entry->sourceLabel());
            $sheet->setCellValue('D'.$row, $entry->reference);
            $sheet->setCellValue('E'.$row, $entry->description);
            $sheet->setCellValue('F'.$row, $entry->paymentLabel());
            $sheet->setCellValue('G'.$row, $entry->amount);
            $sheet->getStyle('G'.$row)->getNumberFormat()->setFormatCode('#,##0');
            $sheet->setAutoFilter('A1:G'.$row);

            (new Xlsx($spreadsheet))->save($this->path());
            $spreadsheet->disconnectWorksheets();
        } catch (\Throwable $e) {
            Log::warning('Gagal menulis ke Excel keuangan: '.$e->getMessage());
            $this->rebuild();
        }
    }
}
