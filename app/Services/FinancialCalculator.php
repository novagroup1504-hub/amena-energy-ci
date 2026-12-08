<?php

namespace App\Services;

/**
 * Calcule l'avoir financier pour une période donnée.
 *
 * AVOIR = TOTAL_TRANSPORTS − FRAIS_ROUTE − GASOIL − DEPENSES_SUPPLEMENTAIRES
 *
 * Tous les montants sont des entiers FCFA (BIGINT). Aucun float.
 */
class FinancialCalculator
{
    /**
     * Calcule l'avoir à partir des enveloppes globales.
     *
     * @param int $totalTransports  Somme de tous les montants de transport (FCFA)
     * @param int $fraisDeRoute     Somme des frais de route (FCFA)
     * @param int $gasoil           Montant total gasoil (FCFA)
     * @param int $depensesSupp     Somme des dépenses supplémentaires (FCFA)
     * @return int                  Avoir (peut être négatif si dépassement)
     */
    public function calculerAvoir(
        int $totalTransports,
        int $fraisDeRoute,
        int $gasoil,
        int $depensesSupp
    ): int {
        return $totalTransports - $fraisDeRoute - $gasoil - $depensesSupp;
    }

    /**
     * Calcule le total des transports à partir d'une collection d'allocations.
     *
     * @param array<array{taux: int, volume: int}> $allocations
     * @return int
     */
    public function calculerTotalTransports(array $allocations): int
    {
        $total = 0;
        foreach ($allocations as $alloc) {
            $total += $alloc['taux'] * $alloc['volume'];
        }
        return $total;
    }

    /**
     * Calcule le montant d'une seule allocation (taux × volume).
     *
     * @param int $taux    Taux en FCFA/m³ (snapshot au moment de la saisie)
     * @param int $volume  Volume en m³
     * @return int
     */
    public function calculerMontantAllocation(int $taux, int $volume): int
    {
        return $taux * $volume;
    }

    /**
     * Résumé financier complet pour affichage.
     *
     * @return array{
     *   total_transports: int,
     *   frais_route: int,
     *   gasoil: int,
     *   depenses_supp: int,
     *   avoir: int
     * }
     */
    public function resume(
        int $totalTransports,
        int $fraisDeRoute,
        int $gasoil,
        int $depensesSupp
    ): array {
        return [
            'total_transports' => $totalTransports,
            'frais_route'      => $fraisDeRoute,
            'gasoil'           => $gasoil,
            'depenses_supp'    => $depensesSupp,
            'avoir'            => $this->calculerAvoir($totalTransports, $fraisDeRoute, $gasoil, $depensesSupp),
        ];
    }
}
