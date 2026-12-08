<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Transport;
use App\Services\FinancialCalculator;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private FinancialCalculator $calculator) {}

    public function index(Request $request)
    {
        // Période courante : mois en cours par défaut, ajustable par filtre
        $from = $request->get('from', Carbon::now()->startOfMonth()->toDateString());
        $to   = $request->get('to', Carbon::now()->toDateString());

        // --- Totaux transports (validés seulement pour l'avoir) ---
        $totalTransports = (int) Transport::validated()
            ->forPeriod($from, $to)
            ->sum('total_amount');

        // --- Totaux dépenses par type ---
        $fraisDeRoute = (int) Expense::whereHas('category', fn($q) => $q->where('type', 'route'))
            ->forPeriod($from, $to)->sum('amount');

        $gasoil = (int) Expense::whereHas('category', fn($q) => $q->where('type', 'gasoil'))
            ->forPeriod($from, $to)->sum('amount');

        $depensesSupp = (int) Expense::whereHas('category', fn($q) => $q->where('type', 'supplementaire'))
            ->forPeriod($from, $to)->sum('amount');

        $resume = $this->calculator->resume($totalTransports, $fraisDeRoute, $gasoil, $depensesSupp);

        // --- Compteurs ---
        $nbTransports = Transport::forPeriod($from, $to)->count();
        $nbDraft      = Transport::where('status', 'draft')->count();

        // --- Graphique : évolution mensuelle sur 6 mois ---
        $chartData = $this->buildMonthlyChart();

        // --- Derniers transports ---
        $recentTransports = Transport::with(['allocations.station', 'creator'])
            ->orderByDesc('date')->limit(5)->get();

        // --- Dernières dépenses ---
        $recentExpenses = Expense::with('category')
            ->orderByDesc('date')->limit(5)->get();

        return view('dashboard.index', compact(
            'resume', 'nbTransports', 'nbDraft',
            'chartData', 'recentTransports', 'recentExpenses',
            'from', 'to'
        ));
    }

    private function buildMonthlyChart(): array
    {
        $months = collect();
        for ($i = 5; $i >= 0; $i--) {
            $months->push(Carbon::now()->subMonths($i)->startOfMonth());
        }

        $labels = $months->map(fn($m) => $m->format('M Y'))->all();

        $transports = $months->map(function ($m) {
            return (int) Transport::validated()
                ->forPeriod($m->toDateString(), $m->copy()->endOfMonth()->toDateString())
                ->sum('total_amount');
        })->all();

        $depenses = $months->map(function ($m) {
            return (int) Expense::forPeriod($m->toDateString(), $m->copy()->endOfMonth()->toDateString())
                ->sum('amount');
        })->all();

        return compact('labels', 'transports', 'depenses');
    }
}
