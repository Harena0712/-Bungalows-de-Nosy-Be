<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
final class Remises
{
    public static function pourcentageLongueDuree(int $nuits): int
    {
        if ($nuits >= 14) {
            return 15;
        }
        if ($nuits >= 7) {
            return 10;
        }
        return 0;
    }

    public static function sejoursTermines(PDO $db, string $email, string $jour): int
    {
        $requete = $db->prepare(
            'SELECT COUNT(*) FROM reservation
             WHERE LOWER(TRIM(email)) = :email
               AND statut = :statut
               AND depart <= :jour'
        );
        $requete->execute([
            'email' => mb_strtolower(trim($email)),
            'statut' => 'CONFIRMEE',
            'jour' => $jour,
        ]);
        return (int) $requete->fetchColumn();
    }

    public static function pourcentageFidelite(int $sejoursTermines, bool $uneNuitHauteSaison): int
    {
        if ($uneNuitHauteSaison) {
            return 0;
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