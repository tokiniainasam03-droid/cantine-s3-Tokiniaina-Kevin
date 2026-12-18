<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

//==== Règles R1 et R2 : contrôle des saisies et des dates ====
final class Validation
{
    public static function verifierSaisies(PDO $pdo, string $client, string $menu, string $couverts): ?string
    {
        $longueur = mb_strlen(trim($client));
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit faire de 1 à 40 caractères.';
        }

        if (preg_match('/^[0-9]+$/D', $couverts) !== 1 || (int) $couverts < 1 || (int) $couverts > 50) {
            return 'R1 : le nombre de couverts doit être un entier de 1 à 50.';
        }

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        if ((int) $stmt->fetchColumn() === 0) {
            return 'R1 : ce menu n\'existe pas.';
        }

        return null;
    }

    public static function lireDate(string $texte): ?DateTime
    {
        $d = DateTime::createFromFormat('!Y-m-d', $texte);

        return ($d !== false && $d->format('Y-m-d') === $texte) ? $d : null;
    }

    public static function verifierDates(string $debut, string $fin): ?string
    {
        $d = self::lireDate($debut);
        $f = self::lireDate($fin);
        if ($d === null || $f === null) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister.';
        }

        if ($f < $d) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }

        $duree = (int) $d->diff($f)->format('%a') + 1;
        if ($duree > 5) {
            return 'R2 : la durée est de 5 jours au plus.';
        }

        return null;
    }
}