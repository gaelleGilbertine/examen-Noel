<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

/** Règle R7 : séjour minimal (étapes 1 à 3 : nuits, minimum, refus). */
final class SejourMinimal
{
    /**
     * Nuits du séjour, de l'arrivée incluse au départ exclu.
     * Réutilise l'utilitaire Dates::nuits() déjà fourni.
     *
     * @return list<string>
     */
    public static function nuits(string $arrivee, string $depart): array
    {
        return Dates::nuits($arrivee, $depart);
    }

    /** Nombre de nuits du séjour. */
    public static function nombreNuits(string $arrivee, string $depart): int
    {
        return count(self::nuits($arrivee, $depart));
    }

    /**
     * Minimum R7 : 5 nuits si une nuit tombe du 24 décembre au 1er janvier
     * (inclus), sinon 3 nuits si une nuit est de haute saison, sinon 1 nuit.
     * L'exigence la plus forte s'applique.
     */
    public static function minimumNuits(string $arrivee, string $depart): int
    {
        $minimum = 1;

        foreach (self::nuits($arrivee, $depart) as $nuit) {
            if (self::estPeriodeFetes($nuit)) {
                return 5; // exigence la plus forte : on peut s'arrêter ici
            }
            if (Saison::estHaute($nuit)) {
                $minimum = 3;
            }
        }

        return $minimum;
    }

    /**
     * Étape 3 : texte de refus si le séjour est plus court que le minimum R7.
     * Retourne null quand le séjour est conforme.
     */
    public static function erreur(string $arrivee, string $depart): ?string
    {
        $nuits = self::nombreNuits($arrivee, $depart);
        $minimum = self::minimumNuits($arrivee, $depart);

        if ($nuits >= $minimum) {
            return null;
        }

        return sprintf('Séjour trop court : %d nuit(s) minimum (R7).', $minimum);
    }

    /** Vrai si la nuit est comprise entre le 24 décembre et le 1er janvier (inclus). */
    private static function estPeriodeFetes(string $nuit): bool
    {
        if (Dates::lire($nuit) === null) {
            throw new InvalidArgumentException('Date de nuit invalide.');
        }

        $moisJour = substr($nuit, 5);

        return $moisJour >= '12-24' || $moisJour <= '01-01';
    }
}
