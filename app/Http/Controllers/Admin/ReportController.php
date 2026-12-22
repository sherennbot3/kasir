<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Sale;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(private ReportService $reports)
    {
    }

    public function index(): View
    {
        return view('admin.reports.index');
    }

    public function sales(Request $request): View|StreamedResponse
    {
        [$from, $to] = $this->period($request);
        $request->validate([
            'group'   => ['nullable', Rule::in(['day', 'month'])],
            'cashier' => ['nullable', 'integer'],
            'method'  => ['nullable', Rule::in(array_keys(Sale::PAYMENT_METHODS))],
        ]);

        $group = $request->input('group', 'day');
        $report = $this->reports->sales(
            $from,
            $to,
            $group,
            $request->integer('cashier') ?: null,
            $request->string('method')->toString() ?: null,
        );

        $title = 'Laporan Penjualan & Laba';
        $subtitle = $this->periodText($from, $to);

        if ($request->query('export') === 'csv') {
            $s = $report['summary'];
            $lines = [
                [$title],
                ['Periode', $subtitle],
                [],
                [$group === 'month' ? 'Bulan' : 'Tanggal', 'Transaksi', 'Penjualan kotor', 'Diskon', 'Penjualan bersih', 'HPP', 'Laba kotor'],
            ];
            foreach ($report['rows'] as $r) {
                $lines[] = [$r['label'], $r['transactions'], $r['gross'], $r['discount'], $r['net'], $r['cost'], $r['profit']];
            }
            $lines[] = ['TOTAL', $s['transactions'], $s['gross'], $s['discount'], $s['net'], $s['cost'], $s['profit']];

            $lines[] = [];
            $lines[] = ['Per kasir'];
            $lines[] = ['Kasir', 'Transaksi', 'Penjualan bersih'];
            foreach ($report['byCashier'] as $r) {
                $lines[] = [$r['name'], $r['transactions'], $r['net']];
            }

            $lines[] = [];
            $lines[] = ['Per metode bayar'];
            $lines[] = ['Metode', 'Transaksi', 'Penjualan bersih'];
            foreach ($report['byMethod'] as $r) {
                $lines[] = [$r['name'], $r['transactions'], $r['net']];
            }

            return $this->csv($this->filename('penjualan', $from, $to), $lines);
        }

        if ($request->boolean('print')) {
            return view('admin.reports.print', [
                'title' => $title, 'subtitle' => $subtitle,
                'partial' => 'admin.reports._sales', 'report' => $report,
            ]);
        }

        return view('admin.reports.sales', [
            'report'   => $report,
            'from'     => $from,
            'to'       => $to,
            'cashiers' => User::orderBy('name')->get(['id', 'name']),
            'subtitle' => $subtitle,
        ]);
    }

    public function products(Request $request): View|StreamedResponse
    {
        [$from, $to] = $this->period($request);
        $request->validate([
            'category' => ['nullable', 'integer'],
            'sort'     => ['nullable', Rule::in(['qty', 'revenue', 'profit'])],
        ]);

        $report = $this->reports->products($from, $to, $request->integer('category') ?: null, $request->input('sort', 'qty'));

        $title = 'Laporan Produk Terjual';
        $subtitle = $this->periodText($from, $to);

        if ($request->query('export') === 'csv') {
            $lines = [
                [$title],
                ['Periode', $subtitle],
                ['Catatan', 'Penjualan per produk belum dikurangi diskon transaksi'],
                [],
                ['No', 'Produk', 'Kategori', 'Terjual', 'Satuan', 'Penjualan', 'HPP', 'Laba kotor'],
            ];
            foreach ($report['rows'] as $i => $r) {
                $lines[] = [$i + 1, $r['name'], $r['category'], $r['qty'], $r['unit'], $r['revenue'], $r['cost'], $r['profit']];
            }
            $t = $report['totals'];
            $lines[] = ['', 'TOTAL', '', '', '', $t['revenue'], $t['cost'], $t['profit']];

            return $this->csv($this->filename('produk-terjual', $from, $to), $lines);
        }

        if ($request->boolean('print')) {
            return view('admin.reports.print', [
                'title' => $title, 'subtitle' => $subtitle,
                'partial' => 'admin.reports._products', 'report' => $report,
            ]);
        }

        return view('admin.reports.products', [
            'report'     => $report,
            'from'       => $from,
            'to'         => $to,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'subtitle'   => $subtitle,
        ]);
    }

    public function stock(Request $request): View|StreamedResponse
    {
        $request->validate([
            'category' => ['nullable', 'integer'],
            'status'   => ['nullable', Rule::in(['low', 'out', 'active', 'inactive'])],
        ]);

        $report = $this->reports->stock(
            $request->integer('category') ?: null,
            $request->string('status')->toString() ?: null,
        );

        $title = 'Laporan Stok';
        $subtitle = 'Posisi per ' . now()->translatedFormat('d F Y, H:i');

        if ($request->query('export') === 'csv') {
            $lines = [
                [$title],
                ['Posisi', now()->format('d/m/Y H:i')],
                [],
                ['Produk', 'Barcode', 'Kategori', 'Stok', 'Satuan', 'Stok minimum', 'Harga beli', 'Harga jual', 'Nilai stok (harga beli)', 'Nilai jual', 'Status'],
            ];
            $statusLabel = ['out' => 'Habis', 'low' => 'Menipis', 'ok' => 'Aman'];
            foreach ($report['rows'] as $r) {
                $lines[] = [
                    $r['name'], $r['barcode'] ?? '', $r['category'], $r['stock'], $r['unit'], $r['min_stock'],
                    $r['cost_price'], $r['selling_price'], $r['stock_value'], $r['sale_value'],
                    $statusLabel[$r['status']] . ($r['active'] ? '' : ' (nonaktif)'),
                ];
            }
            $t = $report['totals'];
            $lines[] = ['TOTAL', '', '', '', '', '', '', '', $t['stock_value'], $t['sale_value'], ''];

            return $this->csv('laporan-stok-' . now()->format('Y-m-d') . '.csv', $lines);
        }

        if ($request->boolean('print')) {
            return view('admin.reports.print', [
                'title' => $title, 'subtitle' => $subtitle,
                'partial' => 'admin.reports._stock', 'report' => $report,
            ]);
        }

        return view('admin.reports.stock', [
            'report'     => $report,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'subtitle'   => $subtitle,
        ]);
    }

    /** @return array{0: Carbon, 1: Carbon} awal dan akhir periode; bawaan: 1 bulan berjalan sampai hari ini */
    private function period(Request $request): array
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to'   => ['nullable', 'date', Rule::when($request->filled('from'), ['after_or_equal:from'])],
        ]);

        $from = ($request->date('from') ?? now()->startOfMonth())->copy()->startOfDay();
        $to = ($request->date('to') ?? now())->copy()->endOfDay();

        return [$from, $to];
    }

    private function periodText(Carbon $from, Carbon $to): string
    {
        return $from->isSameDay($to)
            ? $from->translatedFormat('d F Y')
            : $from->translatedFormat('d F Y') . ' – ' . $to->translatedFormat('d F Y');
    }

    private function filename(string $name, Carbon $from, Carbon $to): string
    {
        return "laporan-{$name}-{$from->format('Y-m-d')}_{$to->format('Y-m-d')}.csv";
    }

    /**
     * CSV untuk Excel Indonesia: pemisah titik koma, UTF-8 dengan BOM, desimal memakai koma.
     */
    private function csv(string $filename, array $lines): StreamedResponse
    {
        return response()->streamDownload(function () use ($lines) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            foreach ($lines as $line) {
                fputcsv($out, array_map(fn ($value) => $this->csvCell($value), $line), ';', '"', '\\');
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function csvCell(mixed $value): string|int
    {
        if (is_int($value)) {
            return $value;
        }

        if (is_float($value)) {
            return str_replace('.', ',', rtrim(rtrim(number_format($value, 3, '.', ''), '0'), '.'));
        }

        $text = (string) ($value ?? '');

        // Cegah "formula injection": teks yang diawali = + - @ dibaca Excel sebagai rumus
        return preg_match('/^[=+\-@\t\r]/', $text) ? "'" . $text : $text;
    }
}
