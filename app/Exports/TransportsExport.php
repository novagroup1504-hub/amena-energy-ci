<?php

namespace App\Exports;

use App\Models\Transport;
use Illuminate\Support\Collection;

class TransportsExport
{
    public function __construct(
        private string $from,
        private string $to
    ) {}

    public function collection(): Collection
    {
        return Transport::with(['allocations.station', 'creator'])
            ->forPeriod($this->from, $this->to)
            ->orderBy('date')
            ->get()
            ->flatMap(function (Transport $transport) {
                return $transport->allocations->map(fn($alloc) => [
                    'Date'       => $transport->date->format('d/m/Y'),
                    'Référence'  => $transport->reference ?? '',
                    'Station'    => $alloc->station->name ?? '',
                    'Volume (m³)'=> $alloc->volume,
                    'Taux (FCFA/m³)' => $alloc->rate_snapshot,
                    'Montant (FCFA)' => $alloc->amount,
                    'Total transport (FCFA)' => $transport->total_amount,
                    'Statut'     => $transport->status,
                    'Saisi par'  => $transport->creator->name ?? '',
                ]);
            });
    }

    public function toCsv(): string
    {
        $rows   = $this->collection();
        if ($rows->isEmpty()) {
            return "Aucune donnée.\n";
        }

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, array_keys($rows->first()), ';');

        foreach ($rows as $row) {
            fputcsv($handle, array_values($row), ';');
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return $csv;
    }
}
