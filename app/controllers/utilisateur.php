<?php
 require_once 'app/models/utilisateur.php';

    class UtilisateurController{
        private $utilisateurModel;
    
        function __construct($pdo) {
            $this->utilisateurModel = new Utilisateur($pdo);
        }
    
        function getAllUtilisateurs(){
            try {
                return $this->utilisateurModel->getAllUtilisateurs();
            } catch (Exception $e) {
                echo "Erreur : " . $e->getMessage();
                return false;
            }
        }
    
        function getUtilisateurById($id){
            try {
                $utilisateur = $this->utilisateurModel->getUtilisateurById($id);
                if (!$utilisateur) {
                    throw new Exception("Utilisateur non trouvé.");
                }
                return $utilisateur;
            } catch (Exception $e) {
                echo "Erreur : " . $e->getMessage();
                return false;
            }
           
        }

        function createUtilisateur($nom, $prenom, $email, $mot_de_passe){
            try {
                $utilisateur = $this->utilisateurModel->getUtilisateurByEmail($email);
                if ($utilisateur) {
                    throw new Exception("Un utilisateur avec cet email existe déjà.");
                }
                $hash_mdp = password_hash($mot_de_passe, PASSWORD_DEFAULT);
                return $this->utilisateurModel->createUtilisateur($nom, $prenom, $email, $hash_mdp);
            } catch (Exception $e) {
                echo "Erreur : " . $e->getMessage();
                return false;
            }
            
        }
        function updateUtilisateur($id, $nom, $prenom, $email, $mot_de_passe){
            try {
                $utilisateur = $this->utilisateurModel->getUtilisateurById($id);
                if (!$utilisateur) {
                    throw new Exception("Utilisateur non trouvé.");
                }
                 $hash_mdp = password_hash($mot_de_passe, PASSWORD_DEFAULT);
                 return $this->utilisateurModel->updateUtilisateur($id, $nom, $prenom, $email, $hash_mdp);
            } catch (Exception $e) {
                echo "Erreur : " . $e->getMessage();
                return false;
            }
           
        }
        function connectUtilisateur($email, $mot_de_passe){
            try {
                $utilisateur = $this->utilisateurModel->getUtilisateurByEmail($email);
                if (!$utilisateur) {
                    throw new Exception("Utilisateur non trouvé.");
                }
                if (!password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
                    throw new Exception("Mot de passe incorrect.");
                }
                return $this->utilisateurModel->connectUtilisateur($email, $mot_de_passe);
            } catch (Exception $e) {
                echo "Erreur : " . $e->getMessage();
                return false;
            }
            
        }
        
    }
?>