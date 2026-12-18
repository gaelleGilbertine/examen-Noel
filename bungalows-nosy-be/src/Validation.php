<?php
declare(strict_types=1);

namespace Bungalows;

final class Validation
{
    public const NUITS_MAX = 30;

    public function erreurs(array $d, string $jour, ?int $capacite): array
    {
        if ($capacite === null) {
            return ['Bungalow inexistant.'];
        }
        if (Dates::lire($d['arrivee']) === null || Dates::lire($d['depart']) === null) {
            return ['Date invalide : utilisez des dates réelles au format AAAA-MM-JJ.'];
        }
        if (Dates::lire($jour) === null) {
            return ['Date du jour invalide.'];
        }

        $erreurs = [];

    /*    if ($d['arrivee'] < $jour) {
            $erreurs[] = "L'arrivée ne peut pas être dans le passé.";
        }
        $departApres = $d['depart'] > $d['arrivee'];
        if (!$departApres) {
            $erreurs[] = "Le départ doit être strictement après l'arrivée.";
        }
        if ($departApres && Dates::ecartJours($d['arrivee'], $d['depart']) > self::NUITS_MAX) {
            $erreurs[] = 'Un séjour dure ' . self::NUITS_MAX . ' nuits au plus.';
        }
        if ($d['adultes'] < 1) {
            $erreurs[] = 'Il faut au moins un adulte.';
        }
    */
        $places = $d['adultes'] + intdiv($d['enfants'] + 1, 2);
        if ($places > $capacite) {
            $erreurs[] = "Capacité dépassée : $places places nécessaires pour $capacite.";
        }

        return $erreurs;
    }
}