<?php

namespace app\models;

use app\models\config\dataBase;
use PDO;

class Cart
{
    
    public static function add($id_produit, $quantite = 1)
    {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$id_produit])) {
            $_SESSION['cart'][$id_produit] += $quantite;
        } else {
            $_SESSION['cart'][$id_produit] = $quantite;
        }
    }

    
    public static function update($id_produit, $quantite)
    {
        if ($quantite <= 0) {
            self::remove($id_produit);
        } else {
            $_SESSION['cart'][$id_produit] = $quantite;
        }
    }

    
    public static function remove($id_produit)
    {
        if (isset($_SESSION['cart'][$id_produit])) {
            unset($_SESSION['cart'][$id_produit]);
        }
    }

    
    public static function getItems()
    {
        if (empty($_SESSION['cart'])) {
            return [];
        }

        $ids = array_keys($_SESSION['cart']);
        $placeholders = str_repeat('?,', count($ids) - 1) . '?';

        $db = dataBase::getCon();
        $sql = "SELECT p.*, m.nomMarque, i.url as image_url 
                FROM produits p 
                LEFT JOIN marques m ON p.id_marque = m.id_marque 
                LEFT JOIN images_produit i ON p.id_produit = i.id_Produit AND i.est_principal = 1
                WHERE p.id_produit IN ($placeholders)";

        $stmt = $db->prepare($sql);
        $stmt->execute($ids);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $cartItems = [];
        foreach ($products as $product) {
            $id = $product['id_produit'];
            $product['quantite'] = $_SESSION['cart'][$id];
            $product['sous_total'] = $product['prixVente'] * $product['quantite'];
            $cartItems[] = $product;
        }

        return $cartItems;
    }

    
    public static function getTotal()
    {
        $items = self::getItems();
        $total = 0;
        foreach ($items as $item) {
            $total += $item['sous_total'];
        }
        return $total;
    }

    
    public static function getCount()
    {
        if (empty($_SESSION['cart'])) {
            return 0;
        }
        return array_sum($_SESSION['cart']);
    }

    
    public static function clear()
    {
        $_SESSION['cart'] = [];
    }
}
