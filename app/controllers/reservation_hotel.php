<?php
  require_once 'app/models/reservation_hotel.php';
  class ReservationHotelController{
        private $reservationHotelModel;
    
        function __construct($pdo) {
            $this->reservationHotelModel = new ReservationHotel($pdo);
        }
    
        function getAllReservationHotels(){
            try {
                return $this->reservationHotelModel->getAllReservationHotels();
            } catch (Exception $e) {
                echo "Erreur : " . $e->getMessage();
                return false;
            }
        }
    
        function getReservationHotelById($id){
            try {
                return $this->reservationHotelModel->getReservationHotelById($id);
            } catch (Exception $e) {
                echo "Erreur : " . $e->getMessage();
                return false;
            }
        }
    }
?>