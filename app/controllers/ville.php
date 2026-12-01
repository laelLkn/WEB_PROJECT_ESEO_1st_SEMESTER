<?php 

require_once  __DIR__ . '/../models/ville.php';


class VilleController{
    private $villeModel;

    function __construct($pdo) {
        $this->villeModel = new Ville($pdo);
    }

    function getAllVilles(){
        try {
            return $this->villeModel->getAllVilles();
        } catch (Exception $e) {
            echo "Erreur : " . $e->getMessage();
            return false;
        }
    }

    function getVilleById($id){
        try {
            return $this->villeModel->getVilleById($id);
        } catch (Exception $e) {
            echo "Erreur : " . $e->getMessage();
            return false;
        }
    }    
}