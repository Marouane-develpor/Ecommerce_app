<?php

namespace app\models;

use app\models\config\dataBase;
use PDO;
use PDOException;

class gestionProduct
{
    private $con;

    public function __construct()
    {
        $this->con = dataBase::getCon();
    }

    
    public function getAll($filters = [])
    {
        try {
            $sql = "SELECT p.*, c.nomCategorie, m.nomMarque, i.url as image_url 
                    FROM produits p 
                    LEFT JOIN categories c ON p.id_categorie = c.id_categorie 
                    LEFT JOIN marques m ON p.id_marque = m.id_marque 
                    LEFT JOIN images_produit i ON p.id_produit = i.id_Produit AND i.est_principal = 1
                    WHERE 1=1";

            $params = [];

            if (!empty($filters['id_categorie'])) {
                $sql .= " AND p.id_categorie = :id_categorie";
                $params['id_categorie'] = $filters['id_categorie'];
            }

            if (!empty($filters['id_marque'])) {
                $sql .= " AND p.id_marque = :id_marque";
                $params['id_marque'] = $filters['id_marque'];
            }

            if (!empty($filters['search'])) {
                $sql .= " AND (p.designation LIKE :search OR p.description LIKE :search)";
                $params['search'] = "%" . $filters['search'] . "%";
            }

            $sql .= " ORDER BY p.id_produit DESC";

            $stmt = $this->con->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error in getAll: " . $e->getMessage());
            return [];
        }
    }

    
    public function getById($id)
    {
        try {
            $sql = "SELECT p.*, c.nomCategorie, m.nomMarque 
                    FROM produits p 
                    LEFT JOIN categories c ON p.id_categorie = c.id_categorie 
                    LEFT JOIN marques m ON p.id_marque = m.id_marque 
                    WHERE p.id_produit = :id";
            $stmt = $this->con->prepare($sql);
            $stmt->execute(['id' => $id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($product) {
                                $imgSql = "SELECT * FROM images_produit WHERE id_Produit = :id";
                $imgStmt = $this->con->prepare($imgSql);
                $imgStmt->execute(['id' => $id]);
                $product['images'] = $imgStmt->fetchAll(PDO::FETCH_ASSOC);

                                $charSql = "SELECT * FROM caracteristiques WHERE id_Produit = :id";
                $charStmt = $this->con->prepare($charSql);
                $charStmt->execute(['id' => $id]);
                $product['caracteristiques'] = $charStmt->fetchAll(PDO::FETCH_ASSOC);
            }

            return $product;
        } catch (PDOException $e) {
            error_log("Error in getById: " . $e->getMessage());
            return null;
        }
    }

    
    public function add($data)
    {
        try {
            $sql = "INSERT INTO produits (designation, prixAchat, prixVente, quantiteStock, stock_critique, description, date_mise_en_vente, id_marque, id_categorie) 
                    VALUES (:designation, :prixAchat, :prixVente, :quantiteStock, :stock_critique, :description, NOW(), :id_marque, :id_categorie)";
            $stmt = $this->con->prepare($sql);
            $stmt->execute([
                'designation' => $data['designation'],
                'prixAchat' => $data['prixAchat'],
                'prixVente' => $data['prixVente'],
                'quantiteStock' => $data['quantiteStock'],
                'stock_critique' => $data['stock_critique'],
                'description' => $data['description'],
                'id_marque' => $data['id_marque'],
                'id_categorie' => $data['id_categorie']
            ]);
            return $this->con->lastInsertId();
        } catch (PDOException $e) {
            error_log("Error in add: " . $e->getMessage());
            return false;
        }
    }

    
    public function update($id, $data)
    {
        try {
            $sql = "UPDATE produits SET 
                    designation = :designation, 
                    prixAchat = :prixAchat, 
                    prixVente = :prixVente, 
                    quantiteStock = :quantiteStock, 
                    stock_critique = :stock_critique, 
                    description = :description, 
                    id_marque = :id_marque, 
                    id_categorie = :id_categorie 
                    WHERE id_produit = :id";
            $stmt = $this->con->prepare($sql);
            return $stmt->execute([
                'id' => $id,
                'designation' => $data['designation'],
                'prixAchat' => $data['prixAchat'],
                'prixVente' => $data['prixVente'],
                'quantiteStock' => $data['quantiteStock'],
                'stock_critique' => $data['stock_critique'],
                'description' => $data['description'],
                'id_marque' => $data['id_marque'],
                'id_categorie' => $data['id_categorie']
            ]);
        } catch (PDOException $e) {
            error_log("Error in update: " . $e->getMessage());
            return false;
        }
    }

    
    public function delete($id)
    {
        try {
            $this->con->beginTransaction();

                        $this->con->prepare("DELETE FROM images_produit WHERE id_Produit = :id")->execute(['id' => $id]);
            $this->con->prepare("DELETE FROM caracteristiques WHERE id_Produit = :id")->execute(['id' => $id]);

                        $stmt = $this->con->prepare("DELETE FROM produits WHERE id_produit = :id");
            $result = $stmt->execute(['id' => $id]);

            $this->con->commit();
            return $result;
        } catch (PDOException $e) {
            $this->con->rollBack();
            error_log("Error in delete: " . $e->getMessage());
            return false;
        }
    }

    
    public function getPromotions($limit = 8)
    {
        try {
            $sql = "SELECT p.*, c.nomCategorie, m.nomMarque, i.url as image_url, pr.valeur_discount
                    FROM produits p 
                    INNER JOIN promotions pr ON p.id_produit = pr.id_Produit
                    LEFT JOIN categories c ON p.id_categorie = c.id_categorie 
                    LEFT JOIN marques m ON p.id_marque = m.id_marque 
                    LEFT JOIN images_produit i ON p.id_produit = i.id_Produit AND i.est_principal = 1
                    WHERE pr.date_debut <= NOW() AND DATE_ADD(pr.date_debut, INTERVAL pr.dure DAY) >= NOW()
                    ORDER BY pr.date_debut DESC";

            if ($limit !== null) {
                $sql .= " LIMIT :limit";
            }

            $stmt = $this->con->prepare($sql);
            if ($limit !== null) {
                $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error in getPromotions: " . $e->getMessage());
            return [];
        }
    }

    
    public function getNewArrivals($limit = 8)
    {
        try {
            $sql = "SELECT p.*, c.nomCategorie, m.nomMarque, i.url as image_url 
                    FROM produits p 
                    LEFT JOIN categories c ON p.id_categorie = c.id_categorie 
                    LEFT JOIN marques m ON p.id_marque = m.id_marque 
                    LEFT JOIN images_produit i ON p.id_produit = i.id_Produit AND i.est_principal = 1
                    ORDER BY p.id_produit DESC
                    LIMIT :limit";
            $stmt = $this->con->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error in getNewArrivals: " . $e->getMessage());
            return [];
        }
    }

    
    public function getPopular($limit = 8)
    {
        try {
            $sql = "SELECT p.*, c.nomCategorie, m.nomMarque, i.url as image_url 
                    FROM produits p 
                    LEFT JOIN categories c ON p.id_categorie = c.id_categorie 
                    LEFT JOIN marques m ON p.id_marque = m.id_marque 
                    LEFT JOIN images_produit i ON p.id_produit = i.id_Produit AND i.est_principal = 1
                    ORDER BY p.quantiteStock DESC
                    LIMIT :limit";
            $stmt = $this->con->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error in getPopular: " . $e->getMessage());
            return [];
        }
    }
}