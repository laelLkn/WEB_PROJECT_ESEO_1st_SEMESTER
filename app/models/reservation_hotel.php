<?php

class ReservationHotel{
    private $pdo;

    function __construct($pdo){
        
        $this->pdo = $pdo;
    }

    function getAllReservationHotels(){

        $stmt = $this->pdo->query(
            'SELECT * FROM reservation_hotel ORDER BY id_reservation_hotel'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function getReservationHotelById($id){

        $stmt = $this->pdo->prepare('SELECT * FROM reservation_hotel WHERE id_reservation_hotel = :id_reservation_hotel');
        $stmt->execute(['id_reservation_hotel' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

   function createReservationHotel(
    $idCommande,
    $idTypeChambre,
    $dateArrivee,
    $dateDepart,
    $nombreChambres
) {
    $nombreChambres = filter_var(
        $nombreChambres,
        FILTER_VALIDATE_INT
    );

    if ($nombreChambres === false || $nombreChambres < 1) {
        throw new InvalidArgumentException(
            'Le nombre de chambres doit être un entier supérieur à zéro.'
        );
    }

    $arrivee = DateTimeImmutable::createFromFormat('!Y-m-d', $dateArrivee);
    $depart = DateTimeImmutable::createFromFormat('!Y-m-d', $dateDepart);

    if (
        !$arrivee ||
        !$depart ||
        $arrivee->format('Y-m-d') !== $dateArrivee ||
        $depart->format('Y-m-d') !== $dateDepart
    ) {
        throw new InvalidArgumentException(
            'Les dates doivent être valides et au format AAAA-MM-JJ.'
        );
    }

    if ($depart <= $arrivee) {
        throw new InvalidArgumentException(
            'La date de départ doit être après la date d’arrivée.'
        );
    }

    $nombreNuits = $arrivee->diff($depart)->days;

    $stmt = $this->pdo->prepare(
        'INSERT INTO reservation_hotel (
            id_commande,
            id_type_chambre,
            date_arrivee,
            date_depart,
            nombre_chambres,
            prix_nuit,
            montant
        )
        SELECT
            :id_commande,
            id_type_chambre,
            :date_arrivee,
            :date_depart,
            :nombre_chambres,
            prix_nuit,
            prix_nuit * :nombre_nuits * :quantite
        FROM type_chambre
        WHERE id_type_chambre = :id_type_chambre'
    );

    $stmt->execute([
        'id_commande' => $idCommande,
        'id_type_chambre' => $idTypeChambre,
        'date_arrivee' => $dateArrivee,
        'date_depart' => $dateDepart,
        'nombre_chambres' => $nombreChambres,
        'nombre_nuits' => $nombreNuits,
        'quantite' => $nombreChambres,
    ]);

    if ($stmt->rowCount() === 0) {
        throw new InvalidArgumentException(
            'Le type de chambre choisi est introuvable.'
        );
    }

    return $this->pdo->lastInsertId();
}

    function updateReservationHotel(
    $id,
    $idCommande,
    $idTypeChambre,
    $dateArrivee,
    $dateDepart,
    $nombreChambres
) {
    if (!$this->pdo->inTransaction()) {
        throw new RuntimeException(
            'Une transaction doit être démarrée avant la modification.'
        );
    }

    $nombreChambres = filter_var(
        $nombreChambres,
        FILTER_VALIDATE_INT
    );

    if ($nombreChambres === false || $nombreChambres < 1) {
        throw new InvalidArgumentException(
            'Le nombre de chambres doit être un entier supérieur à zéro.'
        );
    }

    $arrivee = DateTimeImmutable::createFromFormat('!Y-m-d', $dateArrivee);
    $depart = DateTimeImmutable::createFromFormat('!Y-m-d', $dateDepart);

    if (
        !$arrivee ||
        !$depart ||
        $arrivee->format('Y-m-d') !== $dateArrivee ||
        $depart->format('Y-m-d') !== $dateDepart ||
        $depart <= $arrivee
    ) {
        throw new InvalidArgumentException(
            'Les dates du séjour sont invalides.'
        );
    }

    $nombreNuits = $arrivee->diff($depart)->days;

    $stmt = $this->pdo->prepare(
        'UPDATE reservation_hotel AS reservation
         INNER JOIN type_chambre AS chambre
            ON chambre.id_type_chambre = :id_type_chambre
         SET reservation.id_type_chambre = chambre.id_type_chambre,
             reservation.date_arrivee = :date_arrivee,
             reservation.date_depart = :date_depart,
             reservation.nombre_chambres = :nombre_chambres,
             reservation.prix_nuit = chambre.prix_nuit,
             reservation.montant =
                 chambre.prix_nuit * :nombre_nuits * :quantite
         WHERE reservation.id_reservation_hotel = :id_reservation_hotel
           AND reservation.id_commande = :id_commande'
    );

    return $stmt->execute([
        'id_type_chambre' => $idTypeChambre,
        'date_arrivee' => $dateArrivee,
        'date_depart' => $dateDepart,
        'nombre_chambres' => $nombreChambres,
        'nombre_nuits' => $nombreNuits,
        'quantite' => $nombreChambres,
        'id_reservation_hotel' => $id,
        'id_commande' => $idCommande,
    ]);
}

    function deleteReservationHotel($id){
        
        $stmt = $this->pdo->prepare('DELETE FROM reservation_hotel WHERE id_reservation_hotel = :id_reservation_hotel');
        return $stmt->execute(['id_reservation_hotel' => $id]);
    }

    function getReservationsParCommande($idCommande){
        
        $stmt = $this->pdo->prepare(
            'SELECT * FROM reservation_hotel
             WHERE id_commande = :id_commande
             ORDER BY id_reservation_hotel'
        );

        $stmt->execute(['id_commande' => $idCommande]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    function getReservationsSurPeriode(
    $idTypeChambre,
    $dateArrivee,
    $dateDepart,
    $idReservationExclue = 0
) {
    $stmt = $this->pdo->prepare(
        'SELECT
            reservation_hotel.id_reservation_hotel,
            reservation_hotel.date_arrivee,
            reservation_hotel.date_depart,
            reservation_hotel.nombre_chambres
         FROM reservation_hotel
         INNER JOIN commande
            ON reservation_hotel.id_commande = commande.id_commande
         WHERE reservation_hotel.id_type_chambre = :id_type_chambre
           AND reservation_hotel.date_arrivee < :date_depart
           AND reservation_hotel.date_depart > :date_arrivee
           AND reservation_hotel.id_reservation_hotel <> :id_exclu
           AND commande.statut <> :statut_annule
         ORDER BY reservation_hotel.date_arrivee'
    );

    $stmt->execute([
        'id_type_chambre' => $idTypeChambre,
        'date_arrivee' => $dateArrivee,
        'date_depart' => $dateDepart,
        'id_exclu' => $idReservationExclue,
        'statut_annule' => 'annule',
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function getNombreChambresDisponibles(
    $idTypeChambre,
    $dateArrivee,
    $dateDepart,
    $idReservationExclue = 0
) {
    $arrivee = DateTimeImmutable::createFromFormat('!Y-m-d', $dateArrivee);
    $depart = DateTimeImmutable::createFromFormat('!Y-m-d', $dateDepart);

    if (
        !$arrivee ||
        !$depart ||
        $arrivee->format('Y-m-d') !== $dateArrivee ||
        $depart->format('Y-m-d') !== $dateDepart ||
        $depart <= $arrivee
    ) {
        throw new InvalidArgumentException(
            'Les dates du séjour sont invalides.'
        );
    }

    $stmt = $this->pdo->prepare(
        'SELECT nombre_chambres
         FROM type_chambre
         WHERE id_type_chambre = :id_type_chambre'
    );

    $stmt->execute(['id_type_chambre' => $idTypeChambre]);
    $typeChambre = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($typeChambre === false) {
        throw new InvalidArgumentException(
            'Le type de chambre choisi est introuvable.'
        );
    }

        $reservations = $this->getReservationsSurPeriode(
        $idTypeChambre,
        $dateArrivee,
        $dateDepart,
        $idReservationExclue
    );
    $totalChambres = (int) $typeChambre['nombre_chambres'];
    $disponibles = $totalChambres;

    $nuits = new DatePeriod(
        $arrivee,
        new DateInterval('P1D'),
        $depart
    );

    foreach ($nuits as $nuit) {
        $date = $nuit->format('Y-m-d');
        $chambresOccupees = 0;

        foreach ($reservations as $reservation) {
            if (
                $reservation['date_arrivee'] <= $date &&
                $reservation['date_depart'] > $date
            ) {
                $chambresOccupees += (int) $reservation['nombre_chambres'];
            }
        }

        $disponibles = min(
            $disponibles,
            $totalChambres - $chambresOccupees
        );
    }

    return max(0, $disponibles);
}


function verrouillerTypeChambre($idTypeChambre)
{
    if (!$this->pdo->inTransaction()) {
        throw new RuntimeException(
            'Une transaction doit être démarrée avant le verrouillage.'
        );
    }

    $stmt = $this->pdo->prepare(
        'SELECT id_type_chambre
         FROM type_chambre
         WHERE id_type_chambre = :id_type_chambre
         FOR UPDATE'
    );

    $stmt->execute(['id_type_chambre' => $idTypeChambre]);

    if ($stmt->fetch(PDO::FETCH_ASSOC) === false) {
        throw new InvalidArgumentException(
            'Le type de chambre choisi est introuvable.'
        );
    }

    return true;
}
}