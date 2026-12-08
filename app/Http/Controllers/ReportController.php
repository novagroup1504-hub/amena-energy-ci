<?php

namespace App\Http\Controllers;

use App\Exports\FinancialReportExport;
use App\Exports\TransportsExport;
use App\Models\Citerne;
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
        $from       = $request->get('from', Carbon::now()->startOfMonth()->toDateString());
        $to         = $request->get('to', Carbon::now()->toDateString());
        $citerneId  = $request->get('citerne_id');

        $citernes   = Citerne::orderBy('nom')->get();
        $citerne    = $citerneId ? Citerne::find($citerneId) : null;

        $query = Transport::validated()->forPeriod($from, $to);
        if ($citerneId) {
            $query->where('citerne_id', $citerneId);
        }

        $totalTransports = (int) (clone $query)->sum('total_amount');

        $expenseQuery = Expense::forPeriod($from, $to);
        if ($citerneId) {
            $expenseQuery->whereHas('transport', fn($q) => $q->where('citerne_id', $citerneId));
        }

        $fraisDeRoute = (int) (clone $expenseQuery)->whereHas('category', fn($q) => $q->where('type', 'route'))->sum('amount');
        $gasoil       = (int) (clone $expenseQuery)->whereHas('category', fn($q) => $q->where('type', 'gasoil'))->sum('amount');
        $depensesSupp = (int) (clone $expenseQuery)->whereHas('category', fn($q) => $q->where('type', 'supplementaire'))->sum('amount');

        $resume = $this->calculator->resume($totalTransports, $fraisDeRoute, $gasoil, $depensesSupp);

        return view('reports.index', compact('resume', 'from', 'to', 'citernes', 'citerne', 'citerneId'));
    }

    public function exportPdf(Request $request)
    {
        $from      = $request->get('from', Carbon::now()->startOfMonth()->toDateString());
        $to        = $request->get('to', Carbon::now()->toDateString());
        $citerneId = $request->get('citerne_id');
        $citerne   = $citerneId ? Citerne::find($citerneId) : null;

        $transportQuery = Transport::with(['allocations.station', 'citerne'])->forPeriod($from, $to)->orderBy('date');
        if ($citerneId) {
            $transportQuery->where('citerne_id', $citerneId);
        }
        $transports = $transportQuery->get();

        $expenseQuery = Expense::forPeriod($from, $to);
        if ($citerneId) {
            $expenseQuery->whereHas('transport', fn($q) => $q->where('citerne_id', $citerneId));
        }

        $totalTransports = (int) Transport::validated()->forPeriod($from, $to)
            ->when($citerneId, fn($q) => $q->where('citerne_id', $citerneId))
            ->sum('total_amount');
        $fraisDeRoute    = (int) (clone $expenseQuery)->whereHas('category', fn($q) => $q->where('type', 'route'))->sum('amount');
        $gasoil          = (int) (clone $expenseQuery)->whereHas('category', fn($q) => $q->where('type', 'gasoil'))->sum('amount');
        $depensesSupp    = (int) (clone $expenseQuery)->whereHas('category', fn($q) => $q->where('type', 'supplementaire'))->sum('amount');

        $resume = $this->calculator->resume($totalTransports, $fraisDeRoute, $gasoil, $depensesSupp);

        $pdf = Pdf::loadView('exports.financial-report-pdf', compact('resume', 'transports', 'from', 'to', 'citerne'))
            ->setPaper('a4', 'portrait');

        $citerneSlug = $citerne ? '-' . str($citerne->nom)->slug() : '';
        $filename    = 'rapport' . $citerneSlug . '-' . $from . '-' . $to . '.pdf';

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
