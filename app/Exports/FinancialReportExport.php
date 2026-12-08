<?php

namespace App\Exports;

use App\Models\Expense;
use App\Models\Transport;
use App\Services\FinancialCalculator;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class FinancialReportExport
{
    private array $resume;

    public function __construct(
        private string $from,
        private string $to,
        FinancialCalculator $calculator
    ) {
        $totalTransports = (int) Transport::validated()->forPeriod($from, $to)->sum('total_amount');
        $fraisDeRoute    = (int) Expense::whereHas('category', fn($q) => $q->where('type', 'route'))->forPeriod($from, $to)->sum('amount');
        $gasoil          = (int) Expense::whereHas('category', fn($q) => $q->where('type', 'gasoil'))->forPeriod($from, $to)->sum('amount');
        $depensesSupp    = (int) Expense::whereHas('category', fn($q) => $q->where('type', 'supplementaire'))->forPeriod($from, $to)->sum('amount');

        $this->resume = $calculator->resume($totalTransports, $fraisDeRoute, $gasoil, $depensesSupp);
    }

    public function getResume(): array
    {
        return $this->resume;
    }

    public function toCsv(): string
    {
        $r      = $this->resume;
        $handle = fopen('php://temp', 'r+');

        fputcsv($handle, ['Rapport financier'], ';');
        fputcsv($handle, ['Période', $this->from . ' au ' . $this->to], ';');
        fputcsv($handle, [], ';');
        fputcsv($handle, ['Rubrique', 'Montant (FCFA)'], ';');
        fputcsv($handle, ['Total transports', $r['total_transports']], ';');
        fputcsv($handle, ['Frais de route',   $r['frais_route']],      ';');
        fputcsv($handle, ['Gasoil',           $r['gasoil']],           ';');
        fputcsv($handle, ['Dépenses supp.',   $r['depenses_supp']],    ';');
        fputcsv($handle, ['AVOIR',            $r['avoir']],            ';');

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return $csv;
    }
}
