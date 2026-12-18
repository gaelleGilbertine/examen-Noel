<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Disponibilite;
use Bungalows\SejourMinimal;
use Bungalows\Tarification;
use Bungalows\Validation;
use Bungalows\ValidationDemande;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

Flight::route('POST /devis', function (): void {
    $db = Base::ouvrir();
    $d = demande();
    $jour = jourDuFormulaire();

    $erreurs = ValidationDemande::erreursR1($d, $jour);
    if ($erreurs !== []) {
        page(['saisie' => $d, 'resultat' => ['erreurs' => $erreurs]]);
        return;
    }

    $erreurs = ValidationDemande::erreursR4($d);
    if ($erreurs !== []) {
        page(['saisie' => $d, 'resultat' => ['erreurs' => $erreurs]]);
        return;
    }

    // Capacité du bungalow (null s'il n'existe pas).
    $st = $db->prepare('SELECT capacite, prix_base FROM bungalow WHERE id = ?');
    $st->execute([$d['id_bungalow']]);
    $bungalow = $st->fetch();
    $capacite = $bungalow === false ? null : (int) $bungalow['capacite'];

    $erreurs = (new Validation())->erreurs($d, $jour, $capacite);

    // R2 et R7 ne sont contrôlés que si la demande est valide,
    // mais leurs refus peuvent s'afficher ensemble.
    if (!$erreurs) {
        if (!(new Disponibilite($db))->estLibre($d['id_bungalow'], $d['arrivee'], $d['depart'])) {
            $erreurs[] = 'Bungalow occupé sur cette période.';
        }

        $erreurR7 = SejourMinimal::erreur($d['arrivee'], $d['depart']);
        if ($erreurR7 !== null) {
            $erreurs[] = $erreurR7;
        }
    }

    if ($erreurs) {
        page(['saisie' => $d, 'resultat' => ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false]]);
        return;
    }

    // Étapes 1 et 4 de R7 : on liste les nuits et on n'atteint le calcul du devis
    // que si R1/R3/R4 puis R2/R7 sont tous passés (voir les retours plus haut).
    $nuitsSejour = SejourMinimal::nuits($d['arrivee'], $d['depart']);

    // Étape 4 : R5/R6/R8… ne sont calculés qu'ici, après le contrôle R7.
    $detail = Tarification::detailNuits((int) $bungalow['prix_base'], $d['arrivee'], $d['depart']);
    $nombreNuits = count($detail);
    $nuits = Dates::nuits($d['arrivee'], $d['depart']);
    $sejoursTermines = Tarification::nombreSejoursTermines($db, $d['email'], $jour);
    $pourcentageFidelite = Tarification::pourcentageFidelite($sejoursTermines, $nuits);

    page([
        'saisie' => $d,
        'resultat' => [
            'lignes' => [
<<<<<<< HEAD
                ['Nombre de nuits', $nombreNuits . ' nuit(s)'],
=======
                ['Nuits (R7)', implode(', ', $nuitsSejour)],
                ['Nombre de nuits', count($nuitsSejour) . ' nuit(s)'],
                ['Séjour minimal (R7)', SejourMinimal::minimumNuits($d['arrivee'], $d['depart']) . ' nuit(s)'],
>>>>>>> gaelle
                ['Sous-total', Tarification::sousTotal($detail)],
                ['Taxe de séjour', Tarification::taxeSejour($d['adultes'], $nombreNuits)],
                ['Remise fidélité', $pourcentageFidelite > 0 ? $pourcentageFidelite . ' %' : 'Aucune'],
            ],
            'detail' => $detail,
            'reservable' => false,
        ],
    ]);
});

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :

//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::start();
