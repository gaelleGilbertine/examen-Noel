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
}
