<?php

namespace app\controllers;

use app\models\Cart;

class CartController
{
    
    public function index()
    {
        $items = Cart::getItems();
        $total = Cart::getTotal();
        require_once '../app/views/cart/index.php';
    }

    
    public function add()
    {
        $id_produit = $_POST['id_produit'] ?? $_GET['id'] ?? null;
        $quantite = $_POST['quantite'] ?? 1;

        if ($id_produit) {
            Cart::add($id_produit, (int) $quantite);
        }

                header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php?controller=cart&action=index'));
        exit;
    }

    
    public function update()
    {
        $id_produit = $_POST['id_produit'] ?? null;
        $quantite = $_POST['quantite'] ?? 0;

        if ($id_produit) {
            Cart::update($id_produit, (int) $quantite);
        }

        header('Location: index.php?controller=cart&action=index');
        exit;
    }

    
    public function remove()
    {
        $id_produit = $_GET['id'] ?? null;

        if ($id_produit) {
            Cart::remove($id_produit);
        }

        header('Location: index.php?controller=cart&action=index');
        exit;
    }

    
    public function clear()
    {
        Cart::clear();
        header('Location: index.php?controller=cart&action=index');
        exit;
    }
}
