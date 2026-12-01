<?php 
  require_once 'app/models/Pays.php';

  class PaysController{
      private $paysModel;

      function __construct($pdo) {
          $this->paysModel = new Pays($pdo);
      }

      function getAllPays(){

          return $this->paysModel->getAllPays();
      }

      function getPaysName($name){

          return $this->paysModel->getPaysName($name);
      }

      function getPaysById($id){

          return $this->paysModel->getPaysById($id);
      }
  }

?>