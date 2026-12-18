# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | RAMANANTSOA Tokiniaina Eric Samoelina | ETU004956 | tokiniainasam03-droid |
| Étudiant B | RAKOTOMALALA Henintsoa Kevin | ETU4982 | kevinrakoto52-a11y |
Adresse du dépôt public : https://github.com/tokiniainasam03-droid/cantine-s3-Tokiniaina-Kevin


---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

- Une branche par tâche (`feature/...`), puis une Pull Request vers `main` relue par l'autre : on ne travaille jamais directement sur `main`, pour éviter les conflits de merge.
- Un fichier par personne : A écrit `src/Validation.php` (R1, R2) et la route `POST /reserver` dans `public/index.php` ; B écrit `src/Disponibilite.php` (R3, R4).
- Contrat entre nos fonctions : chaque règle renvoie `null` si tout va bien, ou un message d'erreur qui commence par le numéro de la règle R3.
- La date du jour vient du champ `date_jour` du formulaire (valeur de test 2026-03-02) ; si elle est invalide, la route reprend 2026-03-02 pour ne pas planter.
- Un refus n'enregistre rien : l'`INSERT` n'est exécuté que si aucune règle n'a renvoyé de message.
- Difficultés : le dépôt Git était dans le dossier parent du projet (mauvais chemins dans les commandes), un `git add` oublié avant un commit, et GitHub refuse le mot de passe (il faut un jeton d'accès personnel).

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur (champ « nombre », champ « date ») se contournent facilement : on peut modifier la page avec l'inspecteur, envoyer une requête avec `curl`, ou utiliser un navigateur qui ne les applique pas. Le serveur reçoit toujours du texte libre et ne peut pas savoir qui l'a envoyé. Il doit donc tout revérifier lui-même avant d'écrire dans la base ; le contrôle du navigateur n'est qu'un confort pour l'utilisateur.

2. La règle est appliquée dans la requête SQL de `Disponibilite::verifierDisponibilite` (R4), avec la condition `statut = 'confirmee'` : seules les réservations confirmées sont additionnées. Si on l'oubliait, la réservation annulée n° 4 (50 couverts le 10 mars) serait comptée, et le 2026-03-10 paraîtrait à 130 couverts au lieu de 80. Mme Hanta verrait des jours « complets » alors qu'il reste de la place, et refuserait des clients à tort (le cas N1-22 serait refusé alors qu'il doit être accepté).

3. L'ordre fixe rend le message prévisible, et chaque règle peut supposer que les précédentes sont satisfaites. R3 et R4 calculent avec les dates et avec le nombre de couverts : si R2 n'a pas déjà vérifié que les dates existent et que R1 a vérifié que les couverts sont un entier, R3 et R4 pourraient donner des erreurs PHP ou de faux résultats. Exemple : la saisie « couverts = 51 » avec « début = 2026-03-03 » viole R1 (51 est trop grand) et R3 (le début est dans moins de 2 jours) ; c'est R1 qui s'affiche, car elle est vérifiée en premier. Le client corrige d'abord R1, puis découvre R3 à l'envoi suivant.
### Niveau 2

1. Les nombres à virgule sont stockés en binaire et ne représentent pas
   exactement 0,1 ou 0,2. En PHP, `0.1 + 0.2 == 0.3` donne `false`, car
   la somme vaut `0.30000000000000004`. Avec des entiers en Ariary, les
   calculs d'argent sont exacts.

2. Marquer « annulée » garde l'historique. Une suppression ferait perdre
   le montant d'origine et le remboursement versé (ainsi que la date
   d'annulation). Le statut suffit à libérer les places, car R4 ignore
   les réservations annulées.

3. Avec la date en paramètre, les tests donnent toujours le même résultat,
   et on peut essayer les cas limites (écarts de 2, 3 ou 7 jours) sans
   changer l'heure de la machine.
