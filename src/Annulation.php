<?php
declare(strict_types=1);

namespace Bungalows;

use DateTimeImmutable;

final class Annulation{

    //annuler reservation et calculer montant R13 , R14
    public static function annuler(int $id, string $jour): array{
        $db = Base::ouvrir();

        //verification date annulation
        if (Dates::lire($jour) === null) {
            return [
                'type' => 'erreur',
                'texte' => "La date d'annulation est invalide."
            ];
        }

        $requete = $db->prepare('SELECT * FROM reservation WHERE id = :id');

        $requete->execute(['id' => $id]);

        $reservation = $requete->fetch();

         if (!$reservation) {
            return [
                'type' => 'erreur',
                'texte' => "Réservation introuvable."
            ];
        }

        //refuser reservation deja annuler
        if ($reservation['statut'] === 'ANNULEE') {
            return [
                'type' => 'erreur',
                'texte' => "Cette réservation est déjà annulée."
            ];
        }

        //refuser si sejour deja termine ou commence
        if ($jour >= $reservation['depart']) {
            return [
                'type' => 'erreur',
                'texte' => "Impossible d'annuler : le séjour est terminé."
            ];
        }


        //calculer nombre jour
        $dateAnnulation = new DateTimeImmutable($jour);
        $dateArrivee = new DateTimeImmutable($reservation['arrivee']);

        $joursAvant = (int) $dateAnnulation
            ->diff($dateArrivee)
            ->format('%r%a');

        //verifier saison de la nui arrive
        $hauteSaison = Devis::coefficientSaison($db,$reservation['arrivee']) === 150;

        //pourcentage penalite
        $pourcentage = self::pourcentagePenalite($joursAvant,$hauteSaison);

        //calculer penalite , remboursement
        $net = (int) $reservation['net'];
        $verse = (int) $reservation['verse'];

        $penalite = (int) round(
            $net * $pourcentage / 100,
            0,
            PHP_ROUND_HALF_UP
        );

        $remboursement = max(0, $verse - $penalite);
        $resteDu = max(0, $penalite - $verse);


        //enregistrer annulation
        $db->beginTransaction();

        try {
            $requete = $db->prepare(
                "UPDATE reservation
                 SET statut = 'ANNULEE',
                     penalite = :penalite,
                     remboursement = :remboursement,
                     annulee_le = :jour
                 WHERE id = :id
                   AND statut = 'CONFIRMEE'"
            );

            $requete->execute([
                'penalite' => $penalite,
                'remboursement' => $remboursement,
                'jour' => $jour,
                'id' => $id
            ]);

            if ($requete->rowCount() !== 1) {
                throw new \RuntimeException(
                    "La réservation n'a pas pu être annulée."
                );
            }

            $db->commit();

        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            return [
                'type' => 'erreur',
                'texte' => $e->getMessage()
            ];
        }

        return [
            'type' => 'ok',
            'texte' =>
                "Annulation effectuée. "
                . "Pénalité : " . self::ar($penalite)
                . " | Remboursement : " . self::ar($remboursement)
                . " | Reste dû : " . self::ar($resteDu)
        ];
    }
}