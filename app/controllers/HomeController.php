<?php

namespace app\controllers;

use app\models\gestionProduct;
use app\models\config\dataBase;

class HomeController
{
    private $productModel;

    public function __construct()
    {
        $this->productModel = new gestionProduct();
    }

    public function index()
    {
        $db = dataBase::getCon();

                $categories = $db->query("SELECT * FROM categories LIMIT 6")->fetchAll(\PDO::FETCH_ASSOC);

                $marques = $db->query("SELECT * FROM marques")->fetchAll(\PDO::FETCH_ASSOC);

                $ads = $db->query("SELECT * FROM ads")->fetchAll(\PDO::FETCH_ASSOC);

                $promoProducts = $this->productModel->getPromotions(8);
        $newArrivals = $this->productModel->getNewArrivals(8);
        $popularProducts = $this->productModel->getPopular(8);

        require_once '../app/views/home.php';
    }
}
