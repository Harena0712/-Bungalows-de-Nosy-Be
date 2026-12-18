<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
final class Remises
{
    private const LONGUE_DUREE = 'LONGUE_DUREE';
    private const FIDELITE = 'FIDELITE';

    public static function pourcentageLongueDuree(PDO $db, int $nuits): int
    {
        return self::pourcentageSelonSeuil($db, self::LONGUE_DUREE, $nuits);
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

    public static function pourcentageFidelite(
        PDO $db,
        int $sejoursTermines,
        bool $uneNuitHauteSaison
    ): int
    {
        if ($uneNuitHauteSaison) {
            return 0;
        }
        return self::pourcentageSelonSeuil($db, self::FIDELITE, $sejoursTermines);
    }

    private static function pourcentageSelonSeuil(PDO $db, string $categorie, int $valeur): int
    {
        $requete = $db->prepare(
            'SELECT pourcentage FROM regle_remise
             WHERE categorie = :categorie AND seuil <= :valeur
             ORDER BY seuil DESC
             LIMIT 1'
        );
        $requete->execute([
            'categorie' => $categorie,
            'valeur' => $valeur,
        ]);
        $pourcentage = $requete->fetchColumn();

        return $pourcentage === false ? 0 : (int) $pourcentage;
    }

    public static function choisir(int $longueDuree, int $fidelite): array
    {
        if ($longueDuree === 0 && $fidelite === 0) {
            return ['type' => null, 'pourcentage' => 0];
        }
        if ($longueDuree >= $fidelite) {
            return ['type' => self::LONGUE_DUREE, 'pourcentage' => $longueDuree];
        }
        return ['type' => self::FIDELITE, 'pourcentage' => $fidelite];
    }

    public static function montant(int $sousTotal, int $pourcentage): int
    {
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }

}