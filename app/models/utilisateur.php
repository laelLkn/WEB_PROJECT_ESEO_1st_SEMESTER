<?php

class Utilisateur{
    private $pdo;

    function __construct($pdo){

        $this->pdo = $pdo;
    }

    function getAllUtilisateurs(){

        $stmt = $this->pdo->query(
            'SELECT id_utilisateur, nom, prenom, email, numero_telephone, status, role
             FROM utilisateur
             ORDER BY id_utilisateur'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function getUtilisateurById($id){

        return $this->getUtilisateurParId($id);
    }

    function createUtilisateur($nom, $prenom, $email, $motDePasseHash){

        $stmt = $this->pdo->prepare(
            'INSERT INTO utilisateur (nom, prenom, email, mot_de_passe)
             VALUES (:nom, :prenom, :email, :mot_de_passe)'
        );
        $created = $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'mot_de_passe' => $motDePasseHash,
        ]);

        return $created ? $this->pdo->lastInsertId() : false;
    }

    function updateUtilisateur($id, $nom, $prenom, $email, $motDePasseHash){

        $stmt = $this->pdo->prepare(
            'UPDATE utilisateur
             SET nom = :nom,
                 prenom = :prenom,
                 email = :email,
                 mot_de_passe = :mot_de_passe
             WHERE id_utilisateur = :id_utilisateur'
        );

        return $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'mot_de_passe' => $motDePasseHash,
            'id_utilisateur' => $id,
        ]);
    }

    function deleteUtilisateur($id){
        
        $stmt = $this->pdo->prepare('DELETE FROM utilisateur WHERE id_utilisateur = :id_utilisateur');
        return $stmt->execute(['id_utilisateur' => $id]);
    }

    function getUtilisateurParId($idUtilisateur){

        $stmt = $this->pdo->prepare(
            'SELECT id_utilisateur, nom, prenom, email,
                    numero_telephone, status, role
             FROM utilisateur
             WHERE id_utilisateur = :id_utilisateur'
        );

        $stmt->execute(['id_utilisateur' => $idUtilisateur]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function getUtilisateurParEmail($email){
        
        $stmt = $this->pdo->prepare(
            'SELECT id_utilisateur, nom, prenom, email,
                    numero_telephone, status, role
             FROM utilisateur
             WHERE email = :email'
        );

        $stmt->execute(['email' => $email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


function getUtilisateurByEmail($email)
{
    $stmt = $this->pdo->prepare(
        'SELECT id_utilisateur, nom, prenom, email,
                numero_telephone, status, role, mot_de_passe
         FROM utilisateur
         WHERE email = :email'
    );

    $stmt->execute(['email' => $email]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
}