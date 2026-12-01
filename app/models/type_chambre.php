<?php

class TypeChambre{
    private $pdo;

    function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    function getAllTypeChambres()
    {
        return $this->getAllTypesChambre();
    }

    function getTypeChambreById($id){

        $stmt = $this->pdo->prepare('SELECT * FROM type_chambre WHERE id_type_chambre = :id_type_chambre');
        $stmt->execute(['id_type_chambre' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

   function createTypeChambre(
    $idHotel,
    $prixNuit,
    $type,
    $capacite,
    $nombreChambres
) {
    $capacite = filter_var($capacite, FILTER_VALIDATE_INT);
    $nombreChambres = filter_var(
        $nombreChambres,
        FILTER_VALIDATE_INT
    );

    if ($capacite === false || $capacite < 1) {
        throw new InvalidArgumentException(
            'La capacité doit être un entier supérieur à zéro.'
        );
    }

    if ($nombreChambres === false || $nombreChambres < 0) {
        throw new InvalidArgumentException(
            'Le nombre de chambres doit être un entier supérieur ou égal à zéro.'
        );
    }

    if (!is_numeric($prixNuit) || $prixNuit < 0) {
        throw new InvalidArgumentException(
            'Le prix par nuit doit être supérieur ou égal à zéro.'
        );
    }

    $type = trim($type);

    if ($type === '') {
        throw new InvalidArgumentException(
            'Le type de chambre doit être renseigné.'
        );
    }

    $stmt = $this->pdo->prepare(
        'INSERT INTO type_chambre (
            id_hotel,
            prix_nuit,
            type,
            capacite,
            nombre_chambres
        )
        VALUES (
            :id_hotel,
            :prix_nuit,
            :type,
            :capacite,
            :nombre_chambres
        )'
    );

    $created = $stmt->execute([
        'id_hotel' => $idHotel,
        'prix_nuit' => $prixNuit,
        'type' => $type,
        'capacite' => $capacite,
        'nombre_chambres' => $nombreChambres,
    ]);

    return $created ? $this->pdo->lastInsertId() : false;
}

    function updateTypeChambre($id, $idHotel, $prixNuit){

        $stmt = $this->pdo->prepare(
            'UPDATE type_chambre
             SET id_hotel = :id_hotel,
                 prix_nuit = :prix_nuit
             WHERE id_type_chambre = :id_type_chambre'
        );

        return $stmt->execute([
            'id_hotel' => $idHotel,
            'prix_nuit' => $prixNuit,
            'id_type_chambre' => $id,
        ]);
    }

    function deleteTypeChambre($id){

        $stmt = $this->pdo->prepare('DELETE FROM type_chambre WHERE id_type_chambre = :id_type_chambre');
        return $stmt->execute(['id_type_chambre' => $id]);
    }

    function getAllTypesChambre(){
        
        $stmt = $this->pdo->query(
            'SELECT * FROM type_chambre ORDER BY id_type_chambre'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function getTypesParHotel($idHotel){
        
        $stmt = $this->pdo->prepare(
            'SELECT * FROM type_chambre
             WHERE id_hotel = :id_hotel
             ORDER BY prix_nuit, id_type_chambre'
        );

        $stmt->execute(['id_hotel' => $idHotel]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}