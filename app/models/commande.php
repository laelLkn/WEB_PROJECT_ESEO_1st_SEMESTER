<?php

class Commande
{
    private $pdo;

    function __construct($pdo){

        $this->pdo = $pdo;
    }

    function getAllCommandes(){

        $stmt = $this->pdo->query(
            'SELECT * FROM commande ORDER BY date_commande DESC, id_commande DESC'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function getCommandeById($id){

        $stmt = $this->pdo->prepare('SELECT * FROM commande WHERE id_commande = :id_commande');
        $stmt->execute(['id_commande' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function createCommande(
    $idUtilisateur,
    $reference,
    $dateCommande,
    $montantTotal = 0
) {
    $stmt = $this->pdo->prepare(
        'INSERT INTO commande (
            id_utilisateur,
            reference,
            date_commande,
            montant_total,
            statut
        )
        VALUES (
            :id_utilisateur,
            :reference,
            :date_commande,
            :montant_total,
            :statut
        )'
    );

    $created = $stmt->execute([
        'id_utilisateur' => $idUtilisateur,
        'reference' => $reference,
        'date_commande' => $dateCommande,
        'montant_total' => $montantTotal,
        'statut' => 'en_attente',
    ]);

    return $created ? $this->pdo->lastInsertId() : false;
}

    function updateCommande($id, $idUtilisateur, $reference, $dateCommande){

        $stmt = $this->pdo->prepare(
            'UPDATE commande
             SET id_utilisateur = :id_utilisateur,
                 reference = :reference,
                 date_commande = :date_commande
             WHERE id_commande = :id_commande'
        );

        return $stmt->execute([
            'id_utilisateur' => $idUtilisateur,
            'reference' => $reference,
            'date_commande' => $dateCommande,
            'id_commande' => $id,
        ]);
    }

    function deleteCommande($id){

        $stmt = $this->pdo->prepare('DELETE FROM commande WHERE id_commande = :id_commande');
        return $stmt->execute(['id_commande' => $id]);
    }

    function getCommandesParUtilisateur($idUtilisateur){

        $stmt = $this->pdo->prepare(
            'SELECT * FROM commande
             WHERE id_utilisateur = :id_utilisateur
             ORDER BY date_commande DESC, id_commande DESC'
        );

        $stmt->execute(['id_utilisateur' => $idUtilisateur]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function getCommandeParReference($reference, $idUtilisateur){
        
        $stmt = $this->pdo->prepare(
            'SELECT * FROM commande
             WHERE reference = :reference
               AND id_utilisateur = :id_utilisateur'
        );

        $stmt->execute([
            'reference' => $reference,
            'id_utilisateur' => $idUtilisateur,
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    function recalculerMontantTotal($idCommande)
{
    $stmt = $this->pdo->prepare(
        'UPDATE commande
         SET montant_total =
             COALESCE(
                 (SELECT SUM(montant)
                  FROM reservation_vol
                  WHERE id_commande = :commande_vol),
                 0
             )
             +
             COALESCE(
                 (SELECT SUM(montant)
                  FROM reservation_hotel
                  WHERE id_commande = :commande_hotel),
                 0
             )
         WHERE id_commande = :id_commande'
    );

    return $stmt->execute([
        'commande_vol' => $idCommande,
        'commande_hotel' => $idCommande,
        'id_commande' => $idCommande,
    ]);
}
function verrouillerCommande($idCommande)
{
    if (!$this->pdo->inTransaction()) {
        throw new RuntimeException(
            'Une transaction doit être démarrée avant le verrouillage.'
        );
    }

    $stmt = $this->pdo->prepare(
        'SELECT *
         FROM commande
         WHERE id_commande = :id_commande
         FOR UPDATE'
    );

    $stmt->execute(['id_commande' => $idCommande]);

    $commande = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($commande === false) {
        throw new InvalidArgumentException(
            'La commande est introuvable.'
        );
    }

    return $commande;
}
function validerCommande($idCommande)
{
    if (!$this->pdo->inTransaction()) {
        throw new RuntimeException(
            'Une transaction doit être démarrée avant la validation.'
        );
    }

    $stmt = $this->pdo->prepare(
        'UPDATE commande
         SET statut = :nouveau_statut
         WHERE id_commande = :id_commande
           AND statut = :ancien_statut'
    );

    $stmt->execute([
        'nouveau_statut' => 'valide',
        'id_commande' => $idCommande,
        'ancien_statut' => 'en_attente',
    ]);

    return $stmt->rowCount() === 1;
}
function annulerCommande($idCommande)
{
    if (!$this->pdo->inTransaction()) {
        throw new RuntimeException(
            'Une transaction doit être démarrée avant l’annulation.'
        );
    }

    $stmt = $this->pdo->prepare(
        'UPDATE commande
         SET statut = :nouveau_statut,
             date_annulation = CURRENT_TIMESTAMP
         WHERE id_commande = :id_commande
           AND statut IN (:statut_attente, :statut_valide)'
    );

    $stmt->execute([
        'nouveau_statut' => 'annule',
        'id_commande' => $idCommande,
        'statut_attente' => 'en_attente',
        'statut_valide' => 'valide',
    ]);

    return $stmt->rowCount() === 1;
}
}