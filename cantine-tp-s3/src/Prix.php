<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;

/**
 * R5 (base + majoration express), R6 (remise grand groupe), R7 (arrondi).
 * Tout est en entiers (Ariary). Aucune lecture de l'horloge.
 */
final class Prix
{
    /**
     * Calcule le montant à payer : base -> majoration -> remise -> arrondi.
     * Dates supposées valides (R2).
     */
    public static function calculer(
        int $prixCouvert,
        int $couverts,
        string $debut,
        string $fin,
        string $dateJour
    ): int {
        $jours = self::ecartEnJours($debut, $fin) + 1;
        $repas = $couverts * $jours;

        // R5 : prix de base
        $montant = $repas * $prixCouvert;

        // R5 : majoration express de 10 % si l'écart est de 2 à 4 jours
        $ecart = self::ecartEnJours($dateJour, $debut);
        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant, 10);
        }

        // R6 : remise de 10 % à partir de 100 repas
        if ($repas >= 100) {
            $montant -= intdiv($montant, 10);
        }

        // R7 : arrondi à la centaine supérieure
        return intdiv($montant + 99, 100) * 100;
    }

    private static function ecartEnJours(string $a, string $b): int
    {
        $da = DateTimeImmutable::createFromFormat('!Y-m-d', $a);
        $db = DateTimeImmutable::createFromFormat('!Y-m-d', $b);

        return (int) $da->diff($db)->format('%r%a');
    }
}