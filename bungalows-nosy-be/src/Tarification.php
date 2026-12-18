<?php
declare(strict_types=1);

namespace Bungalows;

/** Calculs de prix liés à R5. */
final class Tarification
{
    /** Prix d'une nuit selon son coefficient de saison. */
    public static function prixNuit(int $prixBase, string $nuit): int
    {
        return intdiv($prixBase * Saison::coefficient($nuit), 100);
    }

    /** Détail des prix pour toutes les nuits du séjour. */
    public static function detailNuits(int $prixBase, string $arrivee, string $depart): array
    {
        $detail = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $detail[] = [$nuit, self::prixNuit($prixBase, $nuit)];
        }

        return $detail;
    }

    /** Somme des prix des nuits. */
    public static function sousTotal(array $detail): int
    {
        return array_sum(array_column($detail, 1));
    }
}
