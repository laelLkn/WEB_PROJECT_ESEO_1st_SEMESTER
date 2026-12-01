<?php 

 require_once 'app/models/hotel.php';


 class HotelController{
     private $hotelModel;

     function __construct($pdo) {
         $this->hotelModel = new Hotel($pdo);
     }

     function getAllHotels(){
         return $this->hotelModel->getAllHotels();
     }

     function getHotelById($id){

         return $this->hotelModel->getHotelById($id);
     }
     
 }