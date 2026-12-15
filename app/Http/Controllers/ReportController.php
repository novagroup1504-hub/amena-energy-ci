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

        $totalTransports = (int) Transport::validated()->forPeriod($from, $to)
            ->when($citerneId, fn($q) => $q->where('citerne_id', $citerneId))
            ->sum('total_amount');

        $fraisDeRoute = (int) Expense::forPeriod($from, $to)->whereHas('category', fn($q) => $q->where('type', 'route'))->sum('amount');
        $gasoil       = (int) Expense::forPeriod($from, $to)->whereHas('category', fn($q) => $q->where('type', 'gasoil'))->sum('amount');
        $depensesSupp = (int) Expense::forPeriod($from, $to)->whereHas('category', fn($q) => $q->where('type', 'supplementaire'))->sum('amount');

        $resume = $this->calculator->resume($totalTransports, $fraisDeRoute, $gasoil, $depensesSupp);

        // Tableau récapitulatif ligne par ligne (comme le cahier manuscrit)
        [$ledger, $totaux] = $this->buildLedger($from, $to, $citerneId);

        // Répartition par station (litres reçus + montant)
        [$stations, $stationsTotaux] = $this->buildStationsReport($from, $to, $citerneId);

        return view('reports.index', compact(
            'resume', 'from', 'to', 'citernes', 'citerne', 'citerneId',
            'ledger', 'totaux', 'stations', 'stationsTotaux'
        ));
    }

    /**
     * Répartition par station : litres reçus et montant total sur la période.
     *
     * @return array{0: array<int,array<string,mixed>>, 1: array<string,int>}
     */
    private function buildStationsReport(string $from, string $to, $citerneId): array
    {
        $allocations = \App\Models\TransportAllocation::with('station')
            ->whereHas('transport', function ($q) use ($from, $to, $citerneId) {
                $q->where('status', 'validated')
                  ->whereBetween('date', [$from, $to])
                  ->when($citerneId, fn($qq) => $qq->where('citerne_id', $citerneId));
            })
            ->get();

        $byStation = [];
        foreach ($allocations as $a) {
            $name = $a->station->name ?? '—';
            if (!isset($byStation[$name])) {
                $byStation[$name] = ['litres' => 0, 'montant' => 0, 'livraisons' => 0];
            }
            $byStation[$name]['litres']     += (int) $a->volume;
            $byStation[$name]['montant']    += (int) $a->amount;
            $byStation[$name]['livraisons'] += 1;
        }

        uasort($byStation, fn($a, $b) => $b['litres'] <=> $a['litres']);

        $stations = [];
        $totaux   = ['litres' => 0, 'montant' => 0, 'livraisons' => 0];
        foreach ($byStation as $name => $d) {
            $stations[] = ['name' => $name] + $d;
            $totaux['litres']     += $d['litres'];
            $totaux['montant']    += $d['montant'];
            $totaux['livraisons'] += $d['livraisons'];
        }

        return [$stations, $totaux];
    }

    /**
     * Construit le tableau financier ligne par ligne, groupé par date,
     * avec l'avoir cumulé — reproduit le cahier de suivi manuscrit.
     *
     * @return array{0: array<int,array<string,mixed>>, 1: array<string,int>}
     */
    private function buildLedger(string $from, string $to, $citerneId): array
    {
        $transports = Transport::validated()->forPeriod($from, $to)
            ->when($citerneId, fn($q) => $q->where('citerne_id', $citerneId))
            ->get(['date', 'total_amount']);

        $expenses = Expense::with('category:id,type')->forPeriod($from, $to)
            ->get(['date', 'category_id', 'amount']);

        $rows = [];
        foreach ($transports as $t) {
            $k = $t->date->format('Y-m-d');
            $rows[$k]['transport'] = ($rows[$k]['transport'] ?? 0) + (int) $t->total_amount;
        }
        $colByType = ['route' => 'frais', 'gasoil' => 'gasoil', 'supplementaire' => 'depenses'];
        foreach ($expenses as $e) {
            $k    = $e->date->format('Y-m-d');
            $type = $e->category->type ?? 'supplementaire';
            $col  = $colByType[$type] ?? 'depenses';
            $rows[$k][$col] = ($rows[$k][$col] ?? 0) + (int) $e->amount;
        }

        ksort($rows);

        $ledger = [];
        $avoir  = 0;
        $totaux = ['transport' => 0, 'frais' => 0, 'gasoil' => 0, 'depenses' => 0, 'avoir' => 0];

        foreach ($rows as $date => $r) {
            $transport = $r['transport'] ?? 0;
            $frais     = $r['frais'] ?? 0;
            $gasoil    = $r['gasoil'] ?? 0;
            $depenses  = $r['depenses'] ?? 0;
            $avoir    += $transport - $frais - $gasoil - $depenses;

            $ledger[] = [
                'date'      => $date,
                'transport' => $transport,
                'frais'     => $frais,
                'gasoil'    => $gasoil,
                'depenses'  => $depenses,
                'avoir'     => $avoir,
            ];

            $totaux['transport'] += $transport;
            $totaux['frais']     += $frais;
            $totaux['gasoil']    += $gasoil;
            $totaux['depenses']  += $depenses;
        }
        $totaux['avoir'] = $avoir;

        return [$ledger, $totaux];
    }

    public function exportPdf(Request $request)
    {
        $from      = $request->get('from', Carbon::now()->startOfMonth()->toDateString());
        $to        = $request->get('to', Carbon::now()->toDateString());
        $citerneId = $request->get('citerne_id');
        $citerne   = $citerneId ? Citerne::find($citerneId) : null;

        $transports = Transport::with(['allocations.station', 'citerne'])
            ->forPeriod($from, $to)
            ->when($citerneId, fn($q) => $q->where('citerne_id', $citerneId))
            ->orderBy('date')
            ->get();

        $totalTransports = (int) Transport::validated()->forPeriod($from, $to)
            ->when($citerneId, fn($q) => $q->where('citerne_id', $citerneId))
            ->sum('total_amount');
        $fraisDeRoute    = (int) Expense::forPeriod($from, $to)->whereHas('category', fn($q) => $q->where('type', 'route'))->sum('amount');
        $gasoil          = (int) Expense::forPeriod($from, $to)->whereHas('category', fn($q) => $q->where('type', 'gasoil'))->sum('amount');
        $depensesSupp    = (int) Expense::forPeriod($from, $to)->whereHas('category', fn($q) => $q->where('type', 'supplementaire'))->sum('amount');

        $resume = $this->calculator->resume($totalTransports, $fraisDeRoute, $gasoil, $depensesSupp);

        [$ledger, $totaux] = $this->buildLedger($from, $to, $citerneId);
        [$stations, $stationsTotaux] = $this->buildStationsReport($from, $to, $citerneId);

        $pdf = Pdf::loadView('exports.financial-report-pdf', compact('resume', 'transports', 'from', 'to', 'citerne', 'ledger', 'totaux', 'stations', 'stationsTotaux'))
            ->setPaper('a4', 'portrait');

        $citerneSlug = $citerne ? '-' . str($citerne->nom)->slug() : '';
        $filename    = 'rapport' . $citerneSlug . '-' . $from . '-' . $to . '.pdf';

        // stream() = affichage inline dans un nouvel onglet : fiable sur mobile/PWA.
        // L'utilisateur voit le PDF et peut l'enregistrer/partager depuis le navigateur.
        return $pdf->stream($filename);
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
