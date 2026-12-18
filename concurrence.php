<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Disponibilite;
use Bungalows\Reservation;

function ouvrirConnexionTest(string $chemin): PDO
{
    $db = new PDO('sqlite:' . $chemin);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
    $db->exec('PRAGMA busy_timeout = 1000');

    return $db;
}

function insererSansVerrou(PDO $db, string $email): void
{
    $requete = $db->prepare(
        "INSERT INTO reservation (
            id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
            statut, net, taxe, verse, cree_le
        ) VALUES (2, 'Test concurrence', :email, '2027-02-20', '2027-02-22', 2, 0,
            'CONFIRMEE', 100000, 8000, 30000, '2026-12-18')"
    );
    $requete->execute(['email' => $email]);
}

$chemin = tempnam(sys_get_temp_dir(), 'bungalows-concurrence-');
if ($chemin === false) {
    throw new RuntimeException('Impossible de créer la base temporaire de test.');
}

$db1 = null;
$db2 = null;
$initialisation = null;

try {
    $initialisation = ouvrirConnexionTest($chemin);
    $initialisation->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $initialisation->exec(file_get_contents(__DIR__ . '/seed.sql'));
    $initialisation = null;

    $db1 = ouvrirConnexionTest($chemin);
    $db2 = ouvrirConnexionTest($chemin);

    $libre1 = Disponibilite::estLibre($db1, 2, '2027-02-20', '2027-02-22');
    $libre2 = Disponibilite::estLibre($db2, 2, '2027-02-20', '2027-02-22');
    if (!$libre1 || !$libre2) {
        throw new RuntimeException('La plage de test sans verrou doit être initialement libre.');
    }

    insererSansVerrou($db1, 'premier@example.com');
    insererSansVerrou($db2, 'second@example.com');
    $doublons = (int) $db1->query(
        "SELECT COUNT(*) FROM reservation
         WHERE id_bungalow = 2 AND arrivee = '2027-02-20' AND depart = '2027-02-22'"
    )->fetchColumn();
    if ($doublons !== 2) {
        throw new RuntimeException("Le scénario sans verrou devait produire deux réservations, obtenu : $doublons.");
    }
    echo "Sans verrou : les deux réservations concurrentes ont été insérées.\n";

    $reservation = Reservation::enregistrer($db2, [
        'id_bungalow' => 2,
        'nom_client' => 'Test protégé',
        'email' => 'protege@example.com',
        'arrivee' => '2027-02-24',
        'depart' => '2027-02-26',
        'adultes' => 2,
        'enfants' => 0,
    ], '2026-12-18');
    if ($reservation['type'] !== 'ok') {
        throw new RuntimeException('Une réservation libre aurait dû être enregistrée : ' . $reservation['texte']);
    }

    $enregistree = $db2->query(
        "SELECT net, taxe, verse, cree_le FROM reservation
         WHERE email = 'protege@example.com'"
    )->fetch();
    if ($enregistree !== [
        'net' => 360000,
        'taxe' => 8000,
        'verse' => 108000,
        'cree_le' => '2026-12-18',
    ]) {
        throw new RuntimeException('Les montants enregistrés ne correspondent pas au devis.');
    }
    echo "Réservation protégée : montant, taxe et acompte enregistrés depuis le devis.\n";

    $db1->exec('BEGIN IMMEDIATE');
    try {
        $resultat = Reservation::enregistrer($db2, [
            'id_bungalow' => 2,
            'nom_client' => 'Test protégé',
            'email' => 'protege@example.com',
            'arrivee' => '2027-02-27',
            'depart' => '2027-03-01',
            'adultes' => 2,
            'enfants' => 0,
        ], '2026-12-18');

        if ($resultat['type'] !== 'erreur' || !str_contains($resultat['texte'], 'autre réservation')) {
            throw new RuntimeException('La seconde réservation aurait dû être refusée pendant le verrou.');
        }
    } finally {
        $db1->exec('ROLLBACK');
    }

    $verrous = (int) $db1->query(
        "SELECT COUNT(*) FROM reservation
         WHERE id_bungalow = 2 AND arrivee = '2027-02-27' AND depart = '2027-03-01'"
    )->fetchColumn();
    if ($verrous !== 0) {
        throw new RuntimeException('Le scénario protégé ne doit créer aucune réservation.');
    }
    echo "Avec BEGIN IMMEDIATE : la seconde réservation est refusée et rien n'est inséré.\n";
} finally {
    $db1 = null;
    $db2 = null;
    $initialisation = null;
    if (is_file($chemin)) {
        unlink($chemin);
    }
}
