<?php

class Ville
{
    private $pdo;

    function __construct($pdo){

        $this->pdo = $pdo;
    }

    function getVilleById($id){

        $stmt = $this->pdo->prepare('SELECT * FROM ville WHERE id_ville = :id_ville');
        $stmt->execute(['id_ville' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function createVille($nom, $idPays){

        $stmt = $this->pdo->prepare(
            'INSERT INTO ville (nom, id_pays)
             VALUES (:nom, :id_pays)'
        );
        $created = $stmt->execute([
            'nom' => $nom,
            'id_pays' => $idPays,
        ]);

        return $created ? $this->pdo->lastInsertId() : false;
    }

    function updateVille($id, $nom, $idPays){

        $stmt = $this->pdo->prepare(
            'UPDATE ville
             SET nom = :nom,
                 id_pays = :id_pays
             WHERE id_ville = :id_ville'
        );

        return $stmt->execute([
            'nom' => $nom,
            'id_pays' => $idPays,
            'id_ville' => $id,
        ]);
    }

    function deleteVille($id){

        $stmt = $this->pdo->prepare('DELETE FROM ville WHERE id_ville = :id_ville');
        return $stmt->execute(['id_ville' => $id]);
    }

    function getAllVilles(){

        $stmt = $this->pdo->query('SELECT * FROM ville ORDER BY nom');

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function getVillesParPays($idPays){
        
        $stmt = $this->pdo->prepare(
            'SELECT * FROM ville WHERE id_pays = :id_pays ORDER BY nom'
        );

        $stmt->execute(['id_pays' => $idPays]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}