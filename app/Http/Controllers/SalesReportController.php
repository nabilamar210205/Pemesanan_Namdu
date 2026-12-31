<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Exports\SalesReportExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SalesReportController extends Controller
{
    /**
     * Helper query untuk menghasilkan agregasi laporan penjualan secara dinamis
     * langsung dari tabel orders dan payments tanpa tabel redundan sales_reports.
     */
    private function getAggregatedSalesQuery($startDate = null, $endDate = null, $direction = 'desc')
    {
        $query = Order::query()
            ->join('payments', 'orders.id', '=', 'payments.order_id')
            ->where('payments.status_bayar', '=', 'sudah_bayar')
            ->selectRaw('DATE(orders.created_at) as tanggal, COUNT(orders.id) as total_transaksi, SUM(orders.total_harga) as total_pendapatan')
            ->groupBy(DB::raw('DATE(orders.created_at)'))
            ->orderBy('tanggal', $direction);

        if ($startDate && $endDate) {
            $query->whereBetween(DB::raw('DATE(orders.created_at)'), [$startDate, $endDate]);
        } elseif ($startDate) {
            $query->whereDate('orders.created_at', '>=', $startDate);
        } elseif ($endDate) {
            $query->whereDate('orders.created_at', '<=', $endDate);
        }

        return $query;
    }

    /**
     * Helper query untuk mengambil rincian setiap transaksi yang sudah lunas.
     */
    private function getDetailedTransactions($startDate = null, $endDate = null, $direction = 'desc')
    {
        $query = Order::with(['table', 'payment.kasir', 'orderItems.menu'])
            ->whereHas('payment', fn ($q) => $q->where('status_bayar', 'sudah_bayar'))
            ->orderBy('created_at', $direction);

        if ($startDate && $endDate) {
            $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        } elseif ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        } elseif ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        return $query->get();
    }

    private function buildPaymentBreakdown($transactions)
    {
        return $transactions->groupBy(function ($o) {
                $m = strtolower(optional($o->payment)->metode_bayar ?? 'tunai');
                return in_array($m, ['kasir', 'cash', '']) ? 'tunai' : $m;
            })
            ->map(function ($group, $method) {
                return [
                    'metode' => $method,
                    'jumlah' => $group->count(),
                    'total' => $group->sum('total_harga'),
                ];
            });
    }

    private function validateDateRange(Request $request): array
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date_format:Y-m-d',
            'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
        ]);

        return [
            $validated['start_date'] ?? null,
            $validated['end_date'] ?? null,
        ];
    }

    public function index(Request $request)
    {
        [$startDate, $endDate] = $this->validateDateRange($request);

        $reports = $this->getAggregatedSalesQuery($startDate, $endDate, 'desc')->get();
        $transactions = $this->getDetailedTransactions($startDate, $endDate, 'desc');
        $paymentBreakdown = $this->buildPaymentBreakdown($transactions);
        $total_pendapatan = $reports->sum('total_pendapatan');
        $total_transaksi = $reports->sum('total_transaksi');

        return view('admin.reports.index', compact(
            'reports',
            'transactions',
            'paymentBreakdown',
            'startDate',
            'endDate',
            'total_pendapatan',
            'total_transaksi'
        ));
    }

    public function exportPdf(Request $request)
    {
        [$startDate, $endDate] = $this->validateDateRange($request);

        $reports = $this->getAggregatedSalesQuery($startDate, $endDate, 'asc')->get();
        $transactions = $this->getDetailedTransactions($startDate, $endDate, 'asc');
        $paymentBreakdown = $this->buildPaymentBreakdown($transactions);
        $total_pendapatan = $reports->sum('total_pendapatan');
        $total_transaksi = $reports->sum('total_transaksi');

        $pdf = Pdf::loadView('admin.reports.pdf', compact(
            'reports',
            'transactions',
            'paymentBreakdown',
            'startDate',
            'endDate',
            'total_pendapatan',
            'total_transaksi'
        ))->setPaper('a4', 'landscape');
        
        return $pdf->download('Laporan_Penjualan_' . ($startDate ?? 'Semua') . '_sd_' . ($endDate ?? 'Semua') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        [$startDate, $endDate] = $this->validateDateRange($request);

        $filename = 'Laporan_Penjualan_' . ($startDate ?? 'Semua') . '_sd_' . ($endDate ?? 'Semua') . '.xlsx';

        return Excel::download(new SalesReportExport($startDate, $endDate), $filename);
    }
}
