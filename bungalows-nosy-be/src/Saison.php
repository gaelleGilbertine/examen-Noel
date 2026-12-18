<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

/** Règles de saison appliquées à une nuit donnée. */
final class Saison
{
    public const COEFFICIENT_HAUTE = 150;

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

    /** Retourne le coefficient de haute saison, ou 100 hors haute saison. */
    public static function coefficient(string $nuit): int
    {
        return self::estHaute($nuit) ? self::COEFFICIENT_HAUTE : 100;
    }
}
