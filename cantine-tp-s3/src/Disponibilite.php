<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use PDO;


final class Disponibilite
{
    public const DELAI_MINIMUM = 2;      
<<<<<<< HEAD
    public const CAPACITE_JOUR = 120;     
=======
     // jours entre la date du jour et le début
    public const CAPACITE_JOUR = 120;     
    // couverts max par jour
>>>>>>> origin/main

   
    public static function verifierDelai(string $debut, string $dateJour): ?string
    {
        $ecart = self::ecartEnJours($dateJour, $debut);

        if ($ecart < self::DELAI_MINIMUM) {
            return 'R3 : la réservation doit commencer au moins '
                . self::DELAI_MINIMUM . ' jours après la date du jour.';
        }

        return null;
    }

    public static function verifierDisponibilite(PDO $pdo, string $debut, string $fin, int $couverts): ?string
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :jour
               AND date_fin   >= :jour"
        );

        $jour = DateTimeImmutable::createFromFormat('!Y-m-d', $debut);
        $dernier = DateTimeImmutable::createFromFormat('!Y-m-d', $fin);

        while ($jour <= $dernier) {
            $dateTexte = $jour->format('Y-m-d');
            $stmt->execute([':jour' => $dateTexte]);
            $dejaReserves = (int) $stmt->fetchColumn();

            if ($dejaReserves + $couverts > self::CAPACITE_JOUR) {
                $reste = self::CAPACITE_JOUR - $dejaReserves;
                return "R4 : le $dateTexte, il ne reste que $reste couvert(s) "
                    . "(demandés : $couverts).";
            }

            $jour = $jour->modify('+1 day');
        }

        return null;
    }

    
    private static function ecartEnJours(string $a, string $b): int
    {
        $da = DateTimeImmutable::createFromFormat('!Y-m-d', $a);
        $db = DateTimeImmutable::createFromFormat('!Y-m-d', $b);

        return (int) $da->diff($db)->format('%r%a');
    }
}