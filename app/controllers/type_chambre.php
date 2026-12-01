<?php 
require_once 'app/models/type_chambre.php';
class TypeChambreController{
    private $typeChambreModel;

    function __construct($pdo) {
        $this->typeChambreModel = new TypeChambre($pdo);
    }

    function getAllTypeChambres(){

        return $this->typeChambreModel->getAllTypeChambres();
    }

    function getTypeChambreById($id){

        return $this->typeChambreModel->getTypeChambreById($id);
    }
    
}
?>