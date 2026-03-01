<?php

class Task
{
private ?int $id = null;
private string $titre;
private ?string $description = null;
private ?int $assigne_a = null;
private string $statut = 'TODO';
private string $priorite = 'MEDIUM';
private ?string $date_echeance = null;
private ?string $created_at = null;
private ?string $updated_at = null;
private ?string $completed_at = null;
private ?int $utilisateur_id = null;
private ?string $cree_le = null;

private $pdo;

public function __construct($db)
{
    $this->pdo=$db;
}

public function setTitre(string $titre): void
{
    $this->titre = $titre;
}
public function setDescription(string $description): void
{
    $this->description = $description;
}
public function setStatut(string $statut): void
{
    $this->statut = $statut;
}
        

public function creatTask()
{
        $sql = "INSERT INTO taches(
                id,titre,description,
                assigne_a,statut,
                priorite,date_echeance,
                created_at,update_at,
                completed_at,utilisateur_id,cree_le) VALUES (
                
                :id,:titre,:description,
                :assigne_a,:statut,
                :priorite,:date_echeance,
                :created_at,:update_at,
                :completed_at,:utilisateur_id,:cree_le
                
                )";
                
    $stmp = $this->pdo->prepare($sql);
}

public function getAll()
{
    $sql = "SELECT * FROM tache ORDER BY created_at DESC";
    $stmt = $this->pdo -> prepare($sql);
    $stmt->execute();
    return $stmt -> fetchAll(PDO::FETCH_ASSOC);
}

public function getById(int $id)
{
    $sql = "SELECT * FROM tache WHERE id = :id LIMIT 1";
    $stmt = $this->pdo -> prepare($sql);
    $stmt->execut([
        ':id' => $id
    ]);
    
    return $stmt->fetch(PDO::FETCH_ASSOC);

}

public function update():bool
{
    $sql = "UPDATE tache SET 
                titre = :titre,
                description = :description,
                statut = :statut,
                priorite = :priorite,
                date_echeance = :date_echeance,
                utilisateur_id = :utilisateur_id,
                updated_at = NOW()
            WHERE id = :id
    
    ";

    $stmt = $this->pdo-> prepare($sql);
    return $stmt -> execute([
        ':titre' => $this->titre,
        ':description' => $this->description,
        ':statut' =>$this->statut,
        ':priorite' => $this->priorite,
        ':date_echeance' => $this->date_echeance,
        ':utilisateur_id' => $this->utilisateur_id,
        ':id'=> $this->id,
    ]);
}

public function delete():bool
{
    $sql = "DELETE FROM tach WHERE id = :id";
    $stmt = $this->pdo->prepare($sql);
    return $stmt->execute([
        ':id' => $this->id
    ]);
}


}








?>