<?php

namespace App\Http\Controllers;

use App\Exports\FinancialReportExport;
use App\Exports\TransportsExport;
use App\Models\Expense;
use App\Models\Transport;
use App\Services\FinancialCalculator;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(private FinancialCalculator $calculator) {}

    public function index(Request $request)
    {
        $from = $request->get('from', Carbon::now()->startOfMonth()->toDateString());
        $to   = $request->get('to', Carbon::now()->toDateString());

        $totalTransports = (int) Transport::validated()->forPeriod($from, $to)->sum('total_amount');
        $fraisDeRoute    = (int) Expense::whereHas('category', fn($q) => $q->where('type', 'route'))->forPeriod($from, $to)->sum('amount');
        $gasoil          = (int) Expense::whereHas('category', fn($q) => $q->where('type', 'gasoil'))->forPeriod($from, $to)->sum('amount');
        $depensesSupp    = (int) Expense::whereHas('category', fn($q) => $q->where('type', 'supplementaire'))->forPeriod($from, $to)->sum('amount');

        $resume = $this->calculator->resume($totalTransports, $fraisDeRoute, $gasoil, $depensesSupp);

        return view('reports.index', compact('resume', 'from', 'to'));
    }

    public function exportPdf(Request $request)
    {
        $from = $request->get('from', Carbon::now()->startOfMonth()->toDateString());
        $to   = $request->get('to', Carbon::now()->toDateString());

        $totalTransports = (int) Transport::validated()->forPeriod($from, $to)->sum('total_amount');
        $fraisDeRoute    = (int) Expense::whereHas('category', fn($q) => $q->where('type', 'route'))->forPeriod($from, $to)->sum('amount');
        $gasoil          = (int) Expense::whereHas('category', fn($q) => $q->where('type', 'gasoil'))->forPeriod($from, $to)->sum('amount');
        $depensesSupp    = (int) Expense::whereHas('category', fn($q) => $q->where('type', 'supplementaire'))->forPeriod($from, $to)->sum('amount');

        $resume     = $this->calculator->resume($totalTransports, $fraisDeRoute, $gasoil, $depensesSupp);
        $transports = Transport::with(['allocations.station'])->forPeriod($from, $to)->orderBy('date')->get();

        $pdf = Pdf::loadView('exports.financial-report-pdf', compact('resume', 'transports', 'from', 'to'))
            ->setPaper('a4', 'portrait');

        $filename = 'rapport-' . $from . '-' . $to . '.pdf';

        return $pdf->download($filename);
    }

    public function exportCsv(Request $request)
    {
        $from = $request->get('from', Carbon::now()->startOfMonth()->toDateString());
        $to   = $request->get('to', Carbon::now()->toDateString());

        $export = new TransportsExport($from, $to);
        $csv    = $export->toCsv();

        return response($csv, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="transports-' . $from . '-' . $to . '.csv"',
        ]);
    }

    public function exportFinancialCsv(Request $request)
    {
        $from   = $request->get('from', Carbon::now()->startOfMonth()->toDateString());
        $to     = $request->get('to', Carbon::now()->toDateString());
        $export = new FinancialReportExport($from, $to, $this->calculator);
        $csv    = $export->toCsv();

        return response($csv, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="rapport-financier-' . $from . '-' . $to . '.csv"',
        ]);
    }
}
