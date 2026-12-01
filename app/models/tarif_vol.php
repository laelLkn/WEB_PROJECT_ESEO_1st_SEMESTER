<?php

class TarifVol
{
    private $pdo;

    function __construct($pdo){

        $this->pdo = $pdo;
    }

    function getTarifVolById($id){

        $stmt = $this->pdo->prepare('SELECT * FROM tarif_vol WHERE id_tarif = :id_tarif');
        $stmt->execute(['id_tarif' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function createTarifVol(
    $idVol,
    $prix,
    $classe,
    $placeTotal,
    $placeDisponible
) {
    $placeTotal = filter_var($placeTotal, FILTER_VALIDATE_INT);
    $placeDisponible = filter_var(
        $placeDisponible,
        FILTER_VALIDATE_INT
    );

    if (
        $placeTotal === false ||
        $placeDisponible === false ||
        $placeTotal < 0 ||
        $placeDisponible < 0 ||
        $placeDisponible > $placeTotal
    ) {
        throw new InvalidArgumentException(
            'Le nombre de places disponibles doit être compris entre zéro et le nombre total de places.'
        );
    }

    if (!is_numeric($prix) || $prix < 0) {
        throw new InvalidArgumentException(
            'Le prix doit être un nombre supérieur ou égal à zéro.'
        );
    }

    $classe = trim($classe);

    if ($classe === '') {
        throw new InvalidArgumentException(
            'La classe doit être renseignée.'
        );
    }

    $stmt = $this->pdo->prepare(
        'INSERT INTO tarif_vol (
            id_vol,
            prix,
            classe,
            place_total,
            place_disponible
        )
        VALUES (
            :id_vol,
            :prix,
            :classe,
            :place_total,
            :place_disponible
        )'
    );

    $created = $stmt->execute([
        'id_vol' => $idVol,
        'prix' => $prix,
        'classe' => $classe,
        'place_total' => $placeTotal,
        'place_disponible' => $placeDisponible,
    ]);

    return $created ? $this->pdo->lastInsertId() : false;
}

    function updateTarifVol($id, $idVol, $prix){

        $stmt = $this->pdo->prepare(
            'UPDATE tarif_vol
             SET id_vol = :id_vol,
                 prix = :prix
             WHERE id_tarif = :id_tarif'
        );

        return $stmt->execute([
            'id_vol' => $idVol,
            'prix' => $prix,
            'id_tarif' => $id,
        ]);
    }

    function deleteTarifVol($id){
        
        $stmt = $this->pdo->prepare('DELETE FROM tarif_vol WHERE id_tarif = :id_tarif');
        return $stmt->execute(['id_tarif' => $id]);
    }

    function getAllTarifsVol(){

        $stmt = $this->pdo->query(
            'SELECT * FROM tarif_vol ORDER BY id_vol, prix, id_tarif'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function getTarifsParVol($idVol){
        
        $stmt = $this->pdo->prepare(
            'SELECT * FROM tarif_vol
             WHERE id_vol = :id_vol
             ORDER BY prix, id_tarif'
        );

        $stmt->execute(['id_vol' => $idVol]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    function reserverPlaces($idTarif, $nombrePassagers)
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
        'UPDATE tarif_vol
         SET place_disponible = place_disponible - :quantite
         WHERE id_tarif = :id_tarif
           AND place_disponible >= :places_demandees'
    );

    $stmt->execute([
        'quantite' => $nombrePassagers,
        'id_tarif' => $idTarif,
        'places_demandees' => $nombrePassagers,
    ]);

    if ($stmt->rowCount() === 0) {
        throw new RuntimeException(
            'Le tarif est introuvable ou le nombre de places disponibles est insuffisant.'
        );
    }

    return true;
}
function libererPlaces($idTarif, $nombrePassagers)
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
        'UPDATE tarif_vol
         SET place_disponible = place_disponible + :quantite
         WHERE id_tarif = :id_tarif
           AND place_disponible + :places_liberees <= place_total'
    );

    $stmt->execute([
        'quantite' => $nombrePassagers,
        'id_tarif' => $idTarif,
        'places_liberees' => $nombrePassagers,
    ]);

    if ($stmt->rowCount() === 0) {
        throw new RuntimeException(
            'Le tarif est introuvable ou le nombre total de places serait dépassé.'
        );
    }

    return true;
}
}

?>