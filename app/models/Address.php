<?php

namespace app\models;

use app\models\config\dataBase;
use PDO;
use Exception;

class Address
{
    private $con;

    public function __construct()
    {
        $this->con = dataBase::getCon();
    }

    
    public function save($data)
    {
        try {
            $sql = "INSERT INTO adresses (pays, ville, nom_de_contact, tel, code_Postal, par_defaut, id_utilisateur) 
                    VALUES (:pays, :ville, :nom, :tel, :cp, :defaut, :id_user)";

            $stmt = $this->con->prepare($sql);
            $stmt->execute([
                'pays' => $data['pays'],
                'ville' => $data['ville'],
                'nom' => $data['nom_de_contact'],
                'tel' => $data['tel'],
                'cp' => $data['code_Postal'],
                'defaut' => $data['par_defaut'] ?? 0,
                'id_user' => $data['id_utilisateur']
            ]);

            return $this->con->lastInsertId();
        } catch (Exception $e) {
            error_log("Error saving address: " . $e->getMessage());
            return false;
        }
    }

    
    public function getByUser($userId)
    {
        $sql = "SELECT * FROM adresses WHERE id_utilisateur = :id";
        $stmt = $this->con->prepare($sql);
        $stmt->execute(['id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
