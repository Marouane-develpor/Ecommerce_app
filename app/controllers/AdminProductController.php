<?php

namespace app\controllers;

use app\models\gestionProduct;
use app\models\config\dataBase;
use PDO;

class AdminProductController
{
    private $productModel;

    public function __construct()
    {
                $this->checkAccess();
        $this->productModel = new gestionProduct();
    }

    private function checkAccess()
    {
                        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

                            }

    public function index()
    {
        $products = $this->productModel->getAll();
        require_once '../app/views/admin/products/index.php';
    }

    public function create()
    {
        $db = dataBase::getCon();
        $categories = $db->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
        $marques = $db->query("SELECT * FROM marques")->fetchAll(PDO::FETCH_ASSOC);
        require_once '../app/views/admin/products/create.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'designation' => $_POST['designation'],
                'prixAchat' => $_POST['prixAchat'],
                'prixVente' => $_POST['prixVente'],
                'quantiteStock' => $_POST['quantiteStock'],
                'stock_critique' => $_POST['stock_critique'],
                'description' => $_POST['description'],
                'id_marque' => $_POST['id_marque'],
                'id_categorie' => $_POST['id_categorie']
            ];

            $productId = $this->productModel->add($data);
            if ($productId) {
                header('Location: index.php?admin=1&action=index');
            } else {
                die("Erreur lors de l'ajout du produit.");
            }
        }
    }

    public function edit($id)
    {
        $product = $this->productModel->getById($id);
        if (!$product) {
            die("Produit non trouvé.");
        }
        $db = dataBase::getCon();
        $categories = $db->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
        $marques = $db->query("SELECT * FROM marques")->fetchAll(PDO::FETCH_ASSOC);
        require_once '../app/views/admin/products/edit.php';
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'designation' => $_POST['designation'],
                'prixAchat' => $_POST['prixAchat'],
                'prixVente' => $_POST['prixVente'],
                'quantiteStock' => $_POST['quantiteStock'],
                'stock_critique' => $_POST['stock_critique'],
                'description' => $_POST['description'],
                'id_marque' => $_POST['id_marque'],
                'id_categorie' => $_POST['id_categorie']
            ];

            if ($this->productModel->update($id, $data)) {
                header('Location: index.php?admin=1&action=index');
            } else {
                die("Erreur lors de la modification du produit.");
            }
        }
    }

    public function delete($id)
    {
        if ($this->productModel->delete($id)) {
            header('Location: index.php?admin=1&action=index');
        } else {
            die("Erreur lors de la suppression du produit.");
        }
    }
}
