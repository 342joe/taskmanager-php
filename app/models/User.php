<?php

class User
{
    private $pdo;
    public function __construct($db)
    {
       $this->pdo = $db;
    }

    public function register($username,$email,$password)
    {
        $hashedPassword = password_hash($password,PASSWORD_BCRYPT);
        $sql = "INSERT INTO utilisateurs(nom_utilisateur, email, mot_de_passe) VALUES (:username, :email, :password)";
        $stmt = $this->pdo->prepare($sql);

        try{
            return $stmt->excute([
                ':username' => $username,
                ':email' => $email,
                ':passeword' => $hashedPassword
            ]);
    
        }catch(Exception $e)
        {
            return false;
        }
    }

    public function login($email,$password)
    {
        $sql= "SELECT FROM utilisateurs WHERE email = :email";
        $stmt=$this->pdo->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password,$user['mot_de_passe']))
            {
                unset($user['mot_de_passe']);
                return $user;
            }

            return false;
    }

    public function getById($id) {
        $sql = "SELECT id, nom_utilisateur, email, date_inscription FROM utilisateurs WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}





?>