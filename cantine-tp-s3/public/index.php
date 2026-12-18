<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Disponibilite;
use App\Validation;
use App\Annulation;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();

    $client = trim((string) ($donnees['client'] ?? ''));
    $menu = (string) ($donnees['menu'] ?? '');
    $couverts = (string) ($donnees['couverts'] ?? '');
    $debut = (string) ($donnees['date_debut'] ?? '');
    $fin = (string) ($donnees['date_fin'] ?? '');
    $dateJour = (string) ($donnees['date_jour'] ?? '');

    if (Validation::lireDate($dateJour) === null) {
        $dateJour = '2026-03-02';
    }

    $erreur = Validation::verifierSaisies($pdo, $client, $menu, $couverts)
        ?? Validation::verifierDates($debut, $fin)
        ?? Disponibilite::verifierDelai($debut, $dateJour)
        ?? Disponibilite::verifierDisponibilite($pdo, $debut, $fin, (int) $couverts);

    if ($erreur === null) {
        $stmt = $pdo->prepare(
            'INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (:client, :menu, :couverts, :debut, :fin, 0, \'confirmee\', :jour)'
        );
        $stmt->execute([
            ':client' => $client,
            ':menu' => $menu,
            ':couverts' => (int) $couverts,
            ':debut' => $debut,
            ':fin' => $fin,
            ':jour' => $dateJour,
        ]);
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $erreur ?? 'Réservation confirmée.',
        'type' => $erreur === null ? 'succes' : 'erreur',
        'saisie' => $erreur === null ? [] : $donnees,
        'dateJour' => $dateJour,
    ]);
});
Flight::route('POST /annuler/@id', function (string $id) {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();
    $dateJour = (string) ($donnees['date_jour'] ?? '');

    [$reussi, $message] = Annulation::annuler($pdo, $id, $dateJour);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $reussi ? 'succes' : 'erreur',
        'saisie' => [],
        'dateJour' => Validation::lireDate($dateJour) !== null ? $dateJour : '2026-03-02',
    ]);
});

Flight::start();

