<?php

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Models\Invoice;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public const TYPES = [
        'daily_sales' => 'Daily Sales',
        'production_pipeline' => 'Production Pipeline',
        'unpaid_invoices' => 'Unpaid Invoices',
    ];

    public function index(Request $request)
    {
        $type = $request->input('type', 'daily_sales');
        abort_unless(isset(self::TYPES[$type]), 404);
        $report = $this->dataset($type, $request->input('from'), $request->input('to'));

        return view('reports.index', ['types' => self::TYPES, 'type' => $type, 'report' => $report]);
    }

    public function export(Request $request, string $type, string $format)
    {
        abort_unless(isset(self::TYPES[$type]) && in_array($format, ['pdf', 'xlsx', 'csv']), 404);
        $report = $this->dataset($type, $request->input('from'), $request->input('to'));
        $file = $type . '_' . now()->format('Ymd_His');

        return match ($format) {
            'pdf' => Pdf::loadView('reports.pdf', ['report' => $report, 'range' => [$request->from, $request->to]])
                ->setPaper('a4', 'landscape')->download("$file.pdf"),
            'xlsx' => Excel::download(new ReportExport($report['headings'], $report['rows']), "$file.xlsx"),
            'csv' => Excel::download(new ReportExport($report['headings'], $report['rows']), "$file.csv", ExcelFormat::CSV),
        };
    }

    private function dataset(string $type, ?string $from, ?string $to): array
    {
        $from = $from ?: null;
        $to = $to ?: null;

        if ($type === 'daily_sales') {
            $rows = Order::where('stage', '!=', 'Cancelled')
                ->when($from, fn ($q) => $q->whereDate('order_date', '>=', $from))
                ->when($to, fn ($q) => $q->whereDate('order_date', '<=', $to))
                ->selectRaw('order_date, count(*) as orders, sum(total_amount) as total')
                ->groupBy('order_date')->orderByDesc('order_date')->get()
                ->map(fn ($r) => [substr((string) $r->order_date, 0, 10), (int) $r->orders, (float) $r->total])->all();

            return ['title' => 'Daily Sales', 'headings' => ['Date', 'Orders', 'Sales (UGX)'], 'rows' => $rows, 'money' => [2]];
        }

        if ($type === 'production_pipeline') {
            $rows = Order::with(['client', 'craftsman'])->whereNotIn('stage', ['Delivered', 'Cancelled'])
                ->orderBy('due_date')->get()
                ->map(fn ($o) => [
                    $o->order_number, $o->client->company_name, $o->stage, $o->craftsman?->name ?? 'Unassigned',
                    $o->due_date->toDateString(), $o->isLate() ? 'LATE' : 'On track',
                ])->all();

            return ['title' => 'Production Pipeline', 'headings' => ['Order', 'Client', 'Stage', 'Craftsman', 'Due date', 'Status'], 'rows' => $rows, 'money' => []];
        }

        $rows = Invoice::with('order.client')->where('status', '!=', 'Paid')
            ->when($from, fn ($q) => $q->whereDate('issue_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('issue_date', '<=', $to))
            ->orderBy('due_date')->get()
            ->map(fn ($i) => [
                $i->invoice_number, $i->order->client->company_name, $i->issue_date->toDateString(), $i->due_date->toDateString(),
                (float) $i->total, (float) $i->amount_paid, (float) $i->balance, $i->isOverdue() ? 'Overdue' : $i->status,
            ])->all();

        return [
            'title' => 'Unpaid Invoices',
            'headings' => ['Invoice', 'Client', 'Issued', 'Due', 'Total (UGX)', 'Paid (UGX)', 'Balance (UGX)', 'Status'],
            'rows' => $rows, 'money' => [4, 5, 6],
        ];
    }
}
