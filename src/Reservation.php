<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use PDOException;

final class Reservation
{
    public static function enregistrer(PDO $db, array $saisie, string $jour): array
    {
        $transactionActive = false;

        try {
            $db->exec('BEGIN IMMEDIATE');
            $transactionActive = true;

            $devis = Devis::calculer($saisie, $jour, $db);
            if ($devis['erreurs'] !== []) {
                return [
                    'type' => 'erreur',
                    'texte' => implode(' ', $devis['erreurs']),
                ];
            }

            $requete = $db->prepare(
                "INSERT INTO reservation (
                    id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                    statut, net, taxe, verse, cree_le
                ) VALUES (
                    :id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
                    'CONFIRMEE', :net, :taxe, :verse, :cree_le
                )"
            );
            $requete->execute([
                'id_bungalow' => (int) $saisie['id_bungalow'],
                'nom_client' => trim((string) $saisie['nom_client']),
                'email' => trim((string) $saisie['email']),
                'arrivee' => (string) $saisie['arrivee'],
                'depart' => (string) $saisie['depart'],
                'adultes' => (int) $saisie['adultes'],
                'enfants' => (int) $saisie['enfants'],
                'net' => $devis['montants']['net'],
                'taxe' => $devis['montants']['taxe'],
                'verse' => $devis['montants']['acompte'],
                'cree_le' => $jour,
            ]);

            $id = $db->lastInsertId();
            $db->exec('COMMIT');
            $transactionActive = false;

            return [
                'type' => 'ok',
                'texte' => "Réservation n° $id enregistrée.",
            ];
        } catch (PDOException $exception) {
            if (self::estVerrouillee($exception)) {
                return [
                    'type' => 'erreur',
                    'texte' => 'Une autre réservation est en cours. Veuillez réessayer.',
                ];
            }
            throw $exception;
        } finally {
            if ($transactionActive) {
                $db->exec('ROLLBACK');
            }
        }
    }

    private static function estVerrouillee(PDOException $exception): bool
    {
        $code = $exception->errorInfo[1] ?? null;
        return is_int($code) && in_array($code & 0xff, [5, 6], true);
    }
}
