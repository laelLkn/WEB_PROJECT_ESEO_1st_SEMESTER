<?php

class ReservationVol
{
    private $pdo;

    function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    function getAllReservationVols(){

        $stmt = $this->pdo->query(
            'SELECT * FROM reservation_vol ORDER BY id_reservation_vol'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function getReservationVolById($id){

        $stmt = $this->pdo->prepare('SELECT * FROM reservation_vol WHERE id_reservation_vol = :id_reservation_vol');
        $stmt->execute(['id_reservation_vol' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function createReservationVol($idCommande, $idTarif, $nombrePassagers)
{
    $nombrePassagers = filter_var(
        $nombrePassagers,
        FILTER_VALIDATE_INT
    );

    if ($nombrePassagers === false || $nombrePassagers < 1) {
        throw new InvalidArgumentException(
            'Le nombre de passagers doit être un entier supérieur à zéro.'
        );
    }

    $stmt = $this->pdo->prepare(
        'INSERT INTO reservation_vol (
            id_commande,
            id_tarif,
            nombre_passagers,
            prix_unitaire,
            montant
        )
        SELECT
            :id_commande,
            id_tarif,
            :nombre_passagers,
            prix,
            prix * :quantite
        FROM tarif_vol
        WHERE id_tarif = :id_tarif'
    );

    $stmt->execute([
        'id_commande' => $idCommande,
        'id_tarif' => $idTarif,
        'nombre_passagers' => $nombrePassagers,
        'quantite' => $nombrePassagers,
            ]);

    if ($stmt->rowCount() === 0) {
        throw new InvalidArgumentException(
            'Le tarif choisi est introuvable.'
        );
    }

    return $this->pdo->lastInsertId();
}
   

function updateReservationVol(
    $id,
    $idCommande,
    $idTarif,
    $nombrePassagers
) {
    if (!$this->pdo->inTransaction()) {
        throw new RuntimeException(
            'Une transaction doit être démarrée avant la modification.'
        );
    }

    $nombrePassagers = filter_var(
        $nombrePassagers,
        FILTER_VALIDATE_INT
    );

    if ($nombrePassagers === false || $nombrePassagers < 1) {
        throw new InvalidArgumentException(
            'Le nombre de passagers doit être un entier supérieur à zéro.'
        );
    }

    $stmt = $this->pdo->prepare(
        'UPDATE reservation_vol AS reservation
         INNER JOIN tarif_vol AS tarif
            ON tarif.id_tarif = :id_tarif
         SET reservation.id_tarif = tarif.id_tarif,
             reservation.nombre_passagers = :nombre_passagers,
             reservation.prix_unitaire = tarif.prix,
             reservation.montant = tarif.prix * :quantite
         WHERE reservation.id_reservation_vol = :id_reservation_vol
           AND reservation.id_commande = :id_commande'
    );

    return $stmt->execute([
        'id_tarif' => $idTarif,
        'nombre_passagers' => $nombrePassagers,
        'quantite' => $nombrePassagers,
        'id_reservation_vol' => $id,
        'id_commande' => $idCommande,
    ]);
}

    function deleteReservationVol($id){
        
        $stmt = $this->pdo->prepare('DELETE FROM reservation_vol WHERE id_reservation_vol = :id_reservation_vol');
        return $stmt->execute(['id_reservation_vol' => $id]);
    }

    function getReservationsParCommande($idCommande){
        
        $stmt = $this->pdo->prepare(
            'SELECT * FROM reservation_vol
             WHERE id_commande = :id_commande
             ORDER BY id_reservation_vol'
        );

        $stmt->execute(['id_commande' => $idCommande]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}