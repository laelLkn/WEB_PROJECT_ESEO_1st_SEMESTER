<?php 
require_once __DIR__ . '/../models/vol.php';
require_once __DIR__ . '/../../config/database.php';


class VolController{
    private $volModel;

    function __construct($pdo) {
        $this->volModel = new Vol($pdo);
    }

    function getAllVols(){
        try {
            return $this->volModel->getAllVols();

        } catch (Exception $e) {
           echo "Erreur : " . $e->getMessage();
            return false;
        }
    }

    function getVolById($id){

    try {
       return $this->volModel->getAllVols();

     }catch (Exception $e) {
        echo "Error: " . $e->getMessage();
        return false;
     }
    }

    function getDestinations(){

    try {
         return $this->volModel->getDestinationsAccueil();  
    }catch (Exception $e) {
        echo " ". $e->getMessage();
        return false;
     } 
   }

}