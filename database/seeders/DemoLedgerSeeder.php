<?php

namespace Database\Seeders;

use App\Models\Citerne;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Station;
use App\Models\Transport;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Données de démonstration reproduisant le cahier manuscrit
 * « TRANSPORT CITERNE DU 10 AU 26/11/26 ».
 *
 * Totaux attendus :
 *   Transport 1 774 000 | Frais route 120 000 | Gasoil 432 000
 *   Dépenses 465 000    | AVOIR 757 000
 *
 * Pour tout supprimer : php artisan db:seed --class=DemoLedgerSeeder --force
 * puis supprimer manuellement, ou vider les tables concernées.
 */
class DemoLedgerSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::role('admin')->first() ?? User::first();
        $uid   = $admin?->id;

        // ── Citerne ───────────────────────────────────────────────
        $citerne = Citerne::firstOrCreate(
            ['nom' => 'Citerne 01'],
            ['immatriculation' => 'CI 7845 AB', 'capacite_litres' => 30000, 'statut' => 'active']
        );

        // ── Stations (tarif de transport : 50 FCFA / litre) ───────
        $cocody   = Station::firstOrCreate(['name' => 'Station Total Cocody'],   ['location' => 'Cocody, Abidjan',   'active' => true]);
        $yop      = Station::firstOrCreate(['name' => 'Station Shell Yopougon'], ['location' => 'Yopougon, Abidjan', 'active' => true]);
        $marcory  = Station::firstOrCreate(['name' => 'Station Petroci Marcory'],['location' => 'Marcory, Abidjan',  'active' => true]);

        $rate = 50; // FCFA par litre

        // ── Transports (statut validé pour apparaître dans les rapports) ──
        // [date, [ [station, litres], ... ]]  — montant = litres × 50
        $transports = [
            ['2026-12-01', [[$cocody, 6340]]],                    // 317 000
            ['2026-12-02', [[$yop, 5900]]],                       // 295 000
            ['2026-12-04', [[$cocody, 4000], [$marcory, 2140]]],  // 307 000
            ['2026-12-05', [[$marcory, 5700]]],                   // 285 000
            ['2026-12-08', [[$yop, 5700]]],                       // 285 000
            ['2026-12-09', [[$cocody, 5700]]],                    // 285 000
        ];

        foreach ($transports as $i => [$date, $allocs]) {
            DB::transaction(function () use ($citerne, $date, $allocs, $rate, $uid, $i) {
                $total = 0;
                foreach ($allocs as [$station, $litres]) {
                    $total += $litres * $rate;
                }

                $transport = Transport::create([
                    'citerne_id'   => $citerne->id,
                    'date'         => $date,
                    'reference'    => 'TR-' . str_replace('-', '', $date),
                    'total_amount' => $total,
                    'status'       => 'validated',
                    'created_by'   => $uid,
                    'validated_by' => $uid,
                    'validated_at' => $date . ' 12:00:00',
                ]);

                foreach ($allocs as [$station, $litres]) {
                    $transport->allocations()->create([
                        'station_id'    => $station->id,
                        'volume'        => $litres,
                        'rate_snapshot' => $rate,
                        'amount'        => $litres * $rate,
                    ]);
                }
            });
        }

        // ── Catégories de dépenses ────────────────────────────────
        $catRoute   = ExpenseCategory::where('type', 'route')->first();
        $catGasoil  = ExpenseCategory::where('type', 'gasoil')->first();
        $catRepar   = ExpenseCategory::where('name', 'Réparation / Entretien')->first() ?? ExpenseCategory::where('type', 'supplementaire')->first();
        $catDivers  = ExpenseCategory::where('name', 'Divers')->first() ?? $catRepar;
        $catCharge  = ExpenseCategory::where('name', 'Chargement / Déchargement')->first() ?? $catRepar;

        // ── Dépenses (frais de route : total 120 000) ─────────────
        $this->expense($catRoute,  '2026-12-02', 30000, 'Frais de route', $uid);
        $this->expense($catRoute,  '2026-12-05', 30000, 'Frais de route', $uid);
        $this->expense($catRoute,  '2026-12-08', 30000, 'Frais de route', $uid);
        $this->expense($catRoute,  '2026-12-09', 30000, 'Frais de route', $uid);

        // ── Gasoil (total 432 000) ────────────────────────────────
        $this->expense($catGasoil, '2026-12-01', 155000, 'Gasoil', $uid);
        $this->expense($catGasoil, '2026-12-03', 122000, 'Gasoil', $uid);
        $this->expense($catGasoil, '2026-12-04', 155000, 'Gasoil', $uid);

        // ── Dépenses supplémentaires (total 465 000) ──────────────
        $this->expense($catRepar,  '2026-12-03', 148000, 'ARV', $uid);
        $this->expense($catDivers, '2026-12-04', 115000, 'TTC', $uid);
        $this->expense($catCharge, '2026-12-09', 202000, 'Chargement / déchargement', $uid);
    }

    private function expense(?ExpenseCategory $cat, string $date, int $amount, string $desc, ?int $uid): void
    {
        if (!$cat) return;

        Expense::create([
            'date'        => $date,
            'category_id' => $cat->id,
            'amount'      => $amount,
            'description' => $desc,
            'created_by'  => $uid,
        ]);
    }
}
