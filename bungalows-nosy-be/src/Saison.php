<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

/** Règles de saison appliquées à une nuit donnée. */
final class Saison
{
    public const COEFFICIENT_HAUTE = 150;
    public const COEFFICIENT_MOYENNE = 120;
    public const COEFFICIENT_BASSE = 100;

    /** Retourne vrai si la nuit est comprise dans une période de haute saison. */
    public static function estHaute(string $nuit): bool
    {
        if (Dates::lire($nuit) === null) {
            throw new InvalidArgumentException('Date de nuit invalide.');
        }

        $moisJour = substr($nuit, 5);

        return ($moisJour >= '07-15' && $moisJour <= '09-15')
            || $moisJour >= '12-15'
            || $moisJour <= '01-05';
    }

        public static function estMoyenne(string $nuit): bool
    {
        if (Dates::lire($nuit) === null) {
            throw new InvalidArgumentException('Date de nuit invalide.');
        }

        $moisJour = substr($nuit, 5); //on retire le 202X

        return ($moisJour >= '05-01' && $moisJour <= '07-14')
            || ($moisJour >= '09-16' && $moisJour <= '11-30');
    }

        public static function estBasse(string $nuit): bool
    {
        if (Dates::lire($nuit) === null) {
            throw new InvalidArgumentException('Date de nuit invalide.');
        }

        $moisJour = substr($nuit, 5); //on retire le 202X

        return ($moisJour >= '01-06' && $moisJour <= '04-30')
            || ($moisJour >= '12-01' && $moisJour <= '12-14');
    }

    public static function coefficient(string $nuit): int
    {
        $coef = 0; 
        if (self::estHaute($nuit)==TRUE)
        {
            return $coef = self::COEFFICIENT_HAUTE;
        }
        elseif (self::estMoyenne($nuit)==TRUE)
        {
            return $coef = self::COEFFICIENT_MOYENNE;
        }
        else
        {
            return $coef = self::COEFFICIENT_BASSE;
        }
    }
}
