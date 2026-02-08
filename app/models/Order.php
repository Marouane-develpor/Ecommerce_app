<?php

namespace app\models;

use app\models\config\dataBase;
use PDO;
use Exception;

class Order
{
    private $con;

    public function __construct()
    {
        $this->con = dataBase::getCon();
    }

    
    public function create($userId, $addressId, $items, $total, $paymentMethod = 'cod')
    {
        try {
            $this->con->beginTransaction();

                        $numCommande = 'CMD-' . strtoupper(uniqid());
            $sql = "INSERT INTO commandes (NumCommande, date_commande, statut, mode_paiement, id_adresse, id_utilisateur) 
                    VALUES (:num, NOW(), 'en_attente', :mode, :id_adresse, :id_user)";

            $stmt = $this->con->prepare($sql);
            $stmt->execute([
                'num' => $numCommande,
                'mode' => $paymentMethod,
                'id_adresse' => $addressId,
                'id_user' => $userId
            ]);

            $orderId = $this->con->lastInsertId();

                        $sqlItem = "INSERT INTO lignescommande (id_produit, id_commande, quantité, prixUnitaire) 
                        VALUES (:id_p, :id_c, :qty, :prix)";
            $stmtItem = $this->con->prepare($sqlItem);

            foreach ($items as $item) {
                $stmtItem->execute([
                    'id_p' => $item['id_produit'],
                    'id_c' => $orderId,
                    'qty' => $item['quantite'],
                    'prix' => $item['prixVente']
                ]);

                                $this->updateStock($item['id_produit'], $item['quantite']);
            }

            $this->con->commit();
            return $orderId;

        } catch (Exception $e) {
            $this->con->rollBack();
            error_log("Error creating order: " . $e->getMessage());
            return false;
        }
    }

    
    private function updateStock($productId, $quantity)
    {
        $sql = "UPDATE produits SET quantiteStock = quantiteStock - :qty WHERE id_produit = :id";
        $stmt = $this->con->prepare($sql);
        $stmt->execute(['qty' => $quantity, 'id' => $productId]);
    }

    
    public function getByUser($userId)
    {
        $sql = "SELECT c.*, a.ville, a.nom_de_contact 
                FROM commandes c 
                LEFT JOIN adresses a ON c.id_adresse = a.id_adresse
                WHERE c.id_utilisateur = :id 
                ORDER BY c.date_commande DESC";
        $stmt = $this->con->prepare($sql);
        $stmt->execute(['id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public function getDetails($orderId)
    {
                $sql = "SELECT c.*, a.* 
                FROM commandes c 
                LEFT JOIN adresses a ON c.id_adresse = a.id_adresse 
                WHERE c.id_commande = :id";
        $stmt = $this->con->prepare($sql);
        $stmt->execute(['id' => $orderId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($order) {
                        $order['items'] = $this->getItems($orderId);

                        $order['total'] = 0;
            foreach ($order['items'] as $item) {
                $order['total'] += $item['quantité'] * $item['prixUnitaire'];
            }
        }

        return $order;
    }

    
    public function getItems($orderId)
    {
        $sql = "SELECT lc.*, p.designation, i.url as image_url 
                FROM lignescommande lc 
                JOIN produits p ON lc.id_produit = p.id_produit 
                LEFT JOIN images_produit i ON p.id_produit = i.id_Produit AND i.est_principal = 1
                WHERE lc.id_commande = :id";
        $stmt = $this->con->prepare($sql);
        $stmt->execute(['id' => $orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
