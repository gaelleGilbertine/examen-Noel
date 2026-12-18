<?php
declare(strict_types=1);

namespace Bungalows;

/** Règle R7 : séjour minimal (étape 1 : liste des nuits du séjour). */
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
}
