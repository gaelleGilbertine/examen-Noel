<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    public function __construct(private PDO $db) {}

    public function estLibre(int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): bool
    {
        return $this->nombreConflits($idBungalow, $arrivee, $depart, $ignorerId) === 0;
    }

    public function nombreConflits(int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): int
    {
        $sql = "
            SELECT
              (SELECT COUNT(*) FROM reservation
                WHERE id_bungalow = :bungalow
                  AND statut = 'CONFIRMEE'
                  AND arrivee < :depart
                  AND depart  > :arrivee
                  AND (:ignorer IS NULL OR id <> :ignorer))
              +
              (SELECT COUNT(*) FROM fermeture
                WHERE id_bungalow = :bungalow
                  AND debut < :depart
                  AND fin   > :arrivee)
        ";
        $st = $this->db->prepare($sql);
        $st->bindValue(':bungalow', $idBungalow, PDO::PARAM_INT);
        $st->bindValue(':arrivee', $arrivee);
        $st->bindValue(':depart', $depart);
        $st->bindValue(':ignorer', $ignorerId, $ignorerId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $st->execute();
        return (int) $st->fetchColumn();
    }
}