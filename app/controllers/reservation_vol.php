
<?php
 require_once '../controllers/reservation_vol.php';
    class ReservationVolController{
        private $reservationVolModel;
    
        function __construct($pdo) {
            $this->reservationVolModel = new ReservationVol($pdo);
        }
    
        function getAllReservationVols(){
        }
    
        function getReservationVolById($id){
        }
    }
?>