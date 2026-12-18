<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Calculs de prix liés à R5 et R6. */
final class Tarification
{
    public const COEFFICIENT_WEEK_END = 120;
    public const TAXE_ADULTE_PAR_NUIT = 2000;

    /** Retourne vrai si la nuit est un vendredi ou un samedi. */
    public static function estWeekEnd(string $nuit): bool
    {
        $date = Dates::lire($nuit);
        if ($date === null) {
            throw new \InvalidArgumentException('Date de nuit invalide.');
        }

        return in_array((int) $date->format('N'), [5, 6], true);
    }

    /** Prix d'une nuit selon ses coefficients de saison et de week-end. */
    public static function prixNuit(int $prixBase, string $nuit): int
    {
        $coefficientSaison = Saison::coefficient($nuit);
        $coefficientWeekEnd = self::estWeekEnd($nuit) ? self::COEFFICIENT_WEEK_END : 100;

        // Arrondi à l'ariary le plus proche : 0,5 est arrondi vers le haut.
        return intdiv($prixBase * $coefficientSaison * $coefficientWeekEnd + 5000, 10000);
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

    /** Taxe de séjour sur les sept premières nuits, enfants exonérés. */
    public static function taxeSejour(int $adultes, int $nombreNuits): int
    {
        return $adultes * min($nombreNuits, 7) * self::TAXE_ADULTE_PAR_NUIT;
    }

    /** Compte les séjours confirmés dont le départ est terminé. */
    public static function nombreSejoursTermines(PDO $db, string $email, string $jour): int
    {
        $st = $db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE statut = 'CONFIRMEE'
               AND UPPER(TRIM(email)) = UPPER(TRIM(:email))
               AND depart <= :jour"
        );
        $st->execute(['email' => $email, 'jour' => $jour]);

        return (int) $st->fetchColumn();
    }

    /** Retourne le pourcentage de remise fidélité applicable. */
    public static function pourcentageFidelite(int $sejoursTermines, array $nuits): int
    {
        foreach ($nuits as $nuit) {
            if (Saison::estHaute($nuit)) {
                return 0;
            }
        }

        if ($sejoursTermines >= 5) {
            return 8;
        }
        if ($sejoursTermines >= 2) {
            return 5;
        }

        return 0;
    }
}
