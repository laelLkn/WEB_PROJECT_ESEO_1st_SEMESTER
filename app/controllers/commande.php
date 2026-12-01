<?php
 
 require_once '';

 class ReservationHotelController{
     private $reservationHotelModel;

     function __construct($pdo) {
         $this->reservationHotelModel = new ReservationHotel($pdo);
     }

     function getAllReservationHotels(){
         return $this->reservationHotelModel->getAllReservationHotels();
     }

     function getReservationHotelById($id){

         return $this->reservationHotelModel->getReservationHotelById($id);
     }
     
 }
?>