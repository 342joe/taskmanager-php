<?php
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/User.php';


class TaskController
{
    private $taskModel;

    public function __construct($db)
    {
       $this->taskModel = new Task($db);
    }

    public function create()
    {
        $data = json_decode(file_get_contents("php://input"),true);

        //validation

        if (empty($data['titre'])) {
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "message" => "Le titre est obligatoire"
            ]);

            return;
        }

        $this->taskModel->setTitre($data['titre']);
        $this ->taskModel->setDescription($data['description '] ?? null);
        $this ->taskModel -> setStatut($data['statut'] ?? "PENDING");

        if ($this->taskModel->creatTask()) {
            echo json_encode([
                "success" => true,
                "message" => "Tache cree avec succes"
            ]);
        }else{
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Erreur lors de la creation"
            ]);
        }
    }
}







?>