<?php

class Vol
{
    private $pdo;

    function __construct($pdo){
        
        $this->pdo = $pdo;
    }

    function getVolById($id) {

        $stmt = $this->pdo->prepare('SELECT * FROM vol WHERE id_vol = :id_vol');
        $stmt->execute(['id_vol' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function createVol(
    $compagnie,
    $villeDepart,
    $villeArrivee,
    $status,
    $numeroVol,
    $typeVol,
    $dateDepart = null,
    $dateRetour = null
) {
    $stmt = $this->pdo->prepare(
        'INSERT INTO vol (
            compagnie,
            ville_depart,
            ville_arrivee,
            status,
            numero_vol,
            type_vol,
            date_depart,
            date_retour
        )
        VALUES (
            :compagnie,
            :ville_depart,
            :ville_arrivee,
            :status,
            :numero_vol,
            :type_vol,
            :date_depart,
            :date_retour
        )'
    );

    $created = $stmt->execute([
        'compagnie' => $compagnie,
        'ville_depart' => $villeDepart,
        'ville_arrivee' => $villeArrivee,
        'status' => $status,
        'numero_vol' => $numeroVol,
        'type_vol' => $typeVol,
        'date_depart' => $dateDepart,
        'date_retour' => $dateRetour,
    ]);

    return $created ? $this->pdo->lastInsertId() : false;
}

    function updateVol($id, $compagnie, $villeDepart, $villeArrivee, $status){

        $stmt = $this->pdo->prepare(
            'UPDATE vol
             SET compagnie = :compagnie,
                 ville_depart = :ville_depart,
                 ville_arrivee = :ville_arrivee,
                 status = :status
             WHERE id_vol = :id_vol'
        );

        return $stmt->execute([
            'compagnie' => $compagnie,
            'ville_depart' => $villeDepart,
            'ville_arrivee' => $villeArrivee,
            'status' => $status,
            'id_vol' => $id,
        ]);
    }

    function deleteVol($id){
        
        $stmt = $this->pdo->prepare('DELETE FROM vol WHERE id_vol = :id_vol');
        return $stmt->execute(['id_vol' => $id]);
    }

    function getAllVols(){

        $stmt = $this->pdo->query(
            'SELECT * FROM vol '
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function getVolsParTrajet($villeDepart, $villeArrivee){

        $stmt = $this->pdo->prepare(
            'SELECT * FROM vol
             WHERE ville_depart = :depart AND ville_arrivee = :arrivee
             ORDER BY date_depart, id_vol'
        );

        $stmt->execute([
            'depart' => $villeDepart,
            'arrivee' => $villeArrivee,
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


function getDestinationsAccueil(){

    $stmt = $this->pdo->query(
        "SELECT pays.nom AS nom_pays, ville.nom AS nom_ville, ville.image,
                pays.continent, ville.superficie, tarif_vol.prix AS tarif, vol.id_vol
         FROM pays
         JOIN tarif_vol ON tarif_vol.id_tarif = (
             SELECT t.id_tarif
             FROM ville AS v
             JOIN vol AS f ON f.ville_arrivee = v.id_ville
             JOIN tarif_vol AS t ON t.id_vol = f.id_vol
             WHERE v.id_pays = pays.id_pays AND t.classe = 'Économie'
             ORDER BY t.prix, v.id_ville, f.id_vol, t.id_tarif
             LIMIT 1
         )
         JOIN vol ON vol.id_vol = tarif_vol.id_vol
         JOIN ville ON ville.id_ville = vol.ville_arrivee
         ORDER BY pays.nom
         LIMIT 10"
    );

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
} 
