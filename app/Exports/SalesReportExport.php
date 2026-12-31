<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SalesReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;
    private int $rowNumber = 0;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $query = Order::with(['table', 'payment.kasir', 'orderItems.menu'])
            ->whereHas('payment', fn ($q) => $q->where('status_bayar', 'sudah_bayar'))
            ->orderBy('created_at', 'desc');

        if ($this->startDate && $this->endDate) {
            $query->whereBetween(DB::raw('DATE(created_at)'), [$this->startDate, $this->endDate]);
        } elseif ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        } elseif ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Order',
            'Tanggal & Waktu',
            'Tipe Pesanan',
            'Meja / Pemesan',
            'Metode Bayar',
            'Kasir',
            'Rincian Menu',
            'Total Harga (IDR)'
        ];
    }

    /**
     * Cegah CSV/Excel Formula Injection jika teks dimulai dengan karakter formula.
     */
    private function sanitizeCell(?string $value): string
    {
        $value = (string) ($value ?? '');
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }
        return $value;
    }

    /**
    * @param \App\Models\Order $row
    */
    public function map($row): array
    {
        $this->rowNumber++;
        $itemsSummary = $row->orderItems->map(function ($it) {
            $name = optional($it->menu)->nama_menu ?? 'Menu';
            return "{$name} (x{$it->qty})";
        })->implode(', ');

        $tableOrType = $row->table ? $row->table->nomor_meja : 'Takeaway';
        $customer = $row->nama_pemesan ?: 'Pelanggan';

        return [
            $this->rowNumber,
            $this->sanitizeCell($row->kode_order),
            $row->created_at->format('Y-m-d H:i:s'),
            strtoupper(str_replace('_', ' ', $row->tipe_pesanan)),
            $this->sanitizeCell("{$tableOrType} - {$customer}"),
            strtoupper(optional($row->payment)->metode_bayar ?? '-'),
            $this->sanitizeCell(optional(optional($row->payment)->kasir)->name ?? '-'),
            $this->sanitizeCell($itemsSummary),
            number_format($row->total_harga, 2, '.', '')
        ];
    }
}
