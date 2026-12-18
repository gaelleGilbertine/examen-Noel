<?php
declare(strict_types=1);

namespace Bungalows;

/** Contrôles de validité d'une demande de séjour. */
final class ValidationDemande
{
    /**
     * Contrôle R1 : vraies dates au format AAAA-MM-JJ, arrivée non passée
     * et départ strictement postérieur à l'arrivée.
     *
     * @param array{arrivee:string, depart:string} $demande
     * @return list<string>
     */
    public static function erreursR1(array $demande, string $jour): array
    {
        $erreurs = [];
        $arrivee = Dates::lire($demande['arrivee']);
        $depart = Dates::lire($demande['depart']);

        if ($arrivee === null || $depart === null) {
            return ['Les dates d’arrivée et de départ doivent être de vraies dates au format AAAA-MM-JJ.'];
        }

        $jourDate = Dates::lire($jour);
        if ($jourDate !== null && $arrivee < $jourDate) {
            $erreurs[] = 'La date d’arrivée ne peut pas être dans le passé.';
        }

        if ($depart <= $arrivee) {
            $erreurs[] = 'La date de départ doit être strictement après la date d’arrivée.';
        }

        return $erreurs;
    }

    /**
     * Contrôle R4 : au moins un adulte et 30 nuits au maximum.
     *
     * Cette méthode est appelée seulement après la validation R1.
     *
     * @param array{arrivee:string, depart:string, adultes:int} $demande
     * @return list<string>
     */
    public static function erreursR4(array $demande): array
    {
        $erreurs = [];
        $nuits = Dates::ecartJours($demande['arrivee'], $demande['depart']);

        if ($nuits > 30) {
            $erreurs[] = 'Le séjour ne peut pas dépasser 30 nuits.';
        }

        if ($demande['adultes'] < 1) {
            $erreurs[] = 'Le séjour doit comprendre au moins un adulte.';
        }

        return $erreurs;
    }
}
