<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

//==== Règle R8 : annulation avec remboursement ====
final class Annulation
{
    public static function annuler(PDO $pdo, string $id, string $dateJour): array
    {
        if (Validation::lireDate($dateJour) === null) {
            return [false, 'R8 : la date du jour est invalide.'];
        }

        if (preg_match('/^[0-9]+$/D', $id) !== 1) {
            return [false, 'R8 : réservation inconnue.'];
        }

        $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => (int) $id]);
        $reservation = $stmt->fetch();

        if ($reservation === false) {
            return [false, 'R8 : réservation inconnue.'];
        }

        if ($reservation['statut'] === 'annulee') {
            return [false, 'R8 : cette réservation est déjà annulée.'];
        }

        $ecart = (int) (new DateTime($dateJour))->diff(new DateTime($reservation['date_debut']))->format('%r%a');
        if ($ecart < 0) {
            return [false, 'R8 : la réservation a déjà commencé, annulation impossible.'];
        }

        if ($ecart >= 7) {
            $pourcentage = 100;
        } elseif ($ecart >= 3) {
            $pourcentage = 50;
        } else {
            $pourcentage = 0;
        }

        $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);

        $stmt = $pdo->prepare(
            "UPDATE reservations
             SET statut = 'annulee', date_annulation = :jour, remboursement = :remboursement
             WHERE id = :id"
        );
        $stmt->execute([
            ':jour' => $dateJour,
            ':remboursement' => $remboursement,
            ':id' => (int) $id,
        ]);

        return [true, 'Réservation n° ' . $id . ' annulée. Remboursement : '
            . number_format($remboursement, 0, '', ' ') . ' Ar (' . $pourcentage . ' %).'];
    }
}