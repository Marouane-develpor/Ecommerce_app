<?php

namespace app\controllers;

use app\models\gestionProduct;

class ProductController
{
    private $productModel;

    public function __construct()
    {
        $this->productModel = new gestionProduct();
    }

    public function index()
    {
        $filters = [
            'id_categorie' => $_GET['cat'] ?? null,
            'id_marque' => $_GET['brand'] ?? null,
            'search' => $_GET['q'] ?? null
        ];

        $products = $this->productModel->getAll($filters);

        $db = \app\models\config\dataBase::getCon();
        $categories = $db->query("SELECT * FROM categories")->fetchAll(\PDO::FETCH_ASSOC);
        $marques = $db->query("SELECT * FROM marques")->fetchAll(\PDO::FETCH_ASSOC);

        require_once '../app/views/products/index.php';
    }

    public function promotions()
    {
        $products = $this->productModel->getPromotions(null);

        $db = \app\models\config\dataBase::getCon();
        $categories = $db->query("SELECT * FROM categories")->fetchAll(\PDO::FETCH_ASSOC);
        $marques = $db->query("SELECT * FROM marques")->fetchAll(\PDO::FETCH_ASSOC);

        require_once '../app/views/products/promotions.php';
    }

    public function show($id)
    {
        $product = $this->productModel->getById($id);
        if (!$product) {
            die("Produit non trouvé.");
        }
        require_once '../app/views/products/show.php';
    }
}
