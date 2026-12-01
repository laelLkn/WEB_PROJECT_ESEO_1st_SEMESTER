<?php

class Hotel
{
    private $pdo;

    function __construct($pdo) {

        $this->pdo = $pdo;
    }

    function getHotelById($id){

        $stmt = $this->pdo->prepare('SELECT * FROM hotel WHERE id_hotel = :id_hotel');
        $stmt->execute(['id_hotel' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function createHotel($nom, $idVille){

        $stmt = $this->pdo->prepare(
            'INSERT INTO hotel (nom, id_ville)
             VALUES (:nom, :id_ville)'
        );
        $created = $stmt->execute([
            'nom' => $nom,
            'id_ville' => $idVille,
        ]);

        return $created ? $this->pdo->lastInsertId() : false;
    }

    function updateHotel($id, $nom, $idVille){

        $stmt = $this->pdo->prepare(
            'UPDATE hotel
             SET nom = :nom,
                 id_ville = :id_ville
             WHERE id_hotel = :id_hotel'
        );

        return $stmt->execute([
            'nom' => $nom,
            'id_ville' => $idVille,
            'id_hotel' => $id,
        ]);
    }

    function deleteHotel($id){

        $stmt = $this->pdo->prepare('DELETE FROM hotel WHERE id_hotel = :id_hotel');
        return $stmt->execute(['id_hotel' => $id]);
    }

    function getAllHotels(){

        $stmt = $this->pdo->query(
            'SELECT * FROM hotel ORDER BY nom'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function getHotelsParVille($idVille){
        
        $stmt = $this->pdo->prepare(
            'SELECT * FROM hotel WHERE id_ville = :id_ville ORDER BY nom, id_hotel'
        );

        $stmt->execute(['id_ville' => $idVille]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}