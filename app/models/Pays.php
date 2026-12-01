<?php

class Pays{

    private $pdo;

    function __construct($pdo){
        
        $this->pdo = $pdo;
    }

    function getPaysById($id) {

        $stmt = $this->pdo->prepare('SELECT * FROM pays WHERE id_pays = :id_pays');
        $stmt->execute(['id_pays' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function createPays($nom){

        $stmt = $this->pdo->prepare(
            'INSERT INTO pays (nom)
             VALUES (:nom)'
        );
        $created = $stmt->execute([
            'nom' => $nom,
        ]);

        return $created ? $this->pdo->lastInsertId() : false;
    }

    function updatePays($id, $nom){
        $stmt = $this->pdo->prepare(
            'UPDATE pays
             SET nom = :nom
             WHERE id_pays = :id_pays'
        );

        return $stmt->execute([
            'nom' => $nom,
            'id_pays' => $id,
        ]);
    }

    function deletePays($id){
        $stmt = $this->pdo->prepare('DELETE FROM pays WHERE id_pays = :id_pays');
        return $stmt->execute(['id_pays' => $id]);
    }

    function getAllPays(){

        $stmt = $this->pdo->query('SELECT * FROM pays ORDER BY nom');

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function getPaysName($name){
        
        $stmt = $this->pdo->prepare('SELECT * FROM pays WHERE nom = :nom');
        $stmt->execute(['nom' => $name]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}  