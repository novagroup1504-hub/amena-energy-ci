<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; margin: 0; padding: 20px; }
        h1 { font-size: 16px; color: #1e3a5f; margin-bottom: 4px; }
        .period { font-size: 11px; color: #64748b; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th { background: #1e3a5f; color: #fff; padding: 6px 10px; text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: 0.05em; }
        td { padding: 6px 10px; border-bottom: 1px solid #e5e7eb; }
        tr:nth-child(even) td { background: #f9fafb; }
        .amount { text-align: right; font-family: monospace; }
        .avoir-row td { background: #1e3a5f !important; color: #fff; font-weight: bold; }
        .avoir-negative td { background: #dc2626 !important; color: #fff; font-weight: bold; }
        .footer { margin-top: 20px; font-size: 10px; color: #94a3b8; text-align: center; }
    </style>
</head>
<body>
    <h1>Amena Energy CI — Rapport financier</h1>
    @isset($citerne)
        @if($citerne)
            <p class="period" style="font-weight:bold; color:#1e3a5f;">Citerne : {{ $citerne->nom }}{{ $citerne->immatriculation ? ' ('.$citerne->immatriculation.')' : '' }}</p>
        @endif
    @endisset
    <p class="period">Période : {{ \Carbon\Carbon::parse($from)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($to)->format('d/m/Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>Rubrique</th>
                <th style="text-align:right">Montant (FCFA)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Total transports (validés)</td>
                <td class="amount">{{ number_format($resume['total_transports'], 0, ',', ' ') }}</td>
            </tr>
            <tr>
                <td>− Frais de route</td>
                <td class="amount">{{ number_format($resume['frais_route'], 0, ',', ' ') }}</td>
            </tr>
            <tr>
                <td>− Gasoil</td>
                <td class="amount">{{ number_format($resume['gasoil'], 0, ',', ' ') }}</td>
            </tr>
            <tr>
                <td>− Dépenses supplémentaires</td>
                <td class="amount">{{ number_format($resume['depenses_supp'], 0, ',', ' ') }}</td>
            </tr>
        </tbody>
        <tfoot>
            <tr class="{{ $resume['avoir'] >= 0 ? 'avoir-row' : 'avoir-negative' }}">
                <td>AVOIR</td>
                <td class="amount">{{ number_format($resume['avoir'], 0, ',', ' ') }}</td>
            </tr>
        </tfoot>
    </table>

    @if (!empty($transports) && $transports->isNotEmpty())
        <h2 style="font-size:13px; color:#1e3a5f; margin-top:24px">Détail des transports</h2>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Réf.</th>
                    <th>Stations</th>
                    <th style="text-align:right">Total (FCFA)</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transports as $t)
                    <tr>
                        <td>{{ $t->date->format('d/m/Y') }}</td>
                        <td>{{ $t->reference ?: '—' }}</td>
                        <td>{{ $t->allocations->pluck('station.name')->filter()->join(', ') ?: '—' }}</td>
                        <td class="amount">{{ number_format($t->total_amount, 0, ',', ' ') }}</td>
                        <td>{{ ['draft' => 'Brouillon', 'validated' => 'Validé', 'cancelled' => 'Annulé'][$t->status] ?? $t->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <p class="footer">Généré le {{ now()->format('d/m/Y à H:i') }} — Amena Energy CI</p>
</body>
</html>
