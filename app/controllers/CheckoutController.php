<?php

namespace app\controllers;

use app\models\Cart;
use app\models\Order;
use app\models\Address;

class CheckoutController
{
    private $orderModel;
    private $addressModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->orderModel = new Order();
        $this->addressModel = new Address();
    }

    
    public function index()
    {
                if (!isset($_SESSION['user_id'])) {
            $_SESSION['redirect_after_login'] = 'index.php?controller=checkout&action=index';
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

                $cartItems = Cart::getItems();
        if (empty($cartItems)) {
            header('Location: index.php?controller=cart&action=index');
            exit;
        }

        $total = Cart::getTotal();
        $userAddresses = $this->addressModel->getByUser($_SESSION['user_id']);

        require_once '../app/views/checkout/index.php';
    }

    
    public function process()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=checkout&action=index');
            exit;
        }

        $userId = $_SESSION['user_id'];
        $cartItems = Cart::getItems();
        $total = Cart::getTotal();

                $addressId = $_POST['address_id'] ?? null;

        if ($addressId === 'new' || !$addressId) {
            $addressData = [
                'pays' => $_POST['pays'],
                'ville' => $_POST['ville'],
                'nom_de_contact' => $_POST['nom_de_contact'],
                'tel' => $_POST['tel'],
                'code_Postal' => $_POST['code_Postal'],
                'par_defaut' => 0,
                'id_utilisateur' => $userId
            ];
            $addressId = $this->addressModel->save($addressData);
        }

                $paymentMethod = $_POST['payment_method'] ?? 'cod';

        if (!$addressId) {
            die("Erreur lors de l'enregistrement de l'adresse.");
        }

                $orderId = $this->orderModel->create($userId, $addressId, $cartItems, $total, $paymentMethod);

        if ($orderId) {
                        Cart::clear();

                        header("Location: index.php?controller=checkout&action=success&id=$orderId");
        } else {
            die("Erreur lors de la création de la commande.");
        }
    }

    
    public function success()
    {
        $orderId = $_GET['id'] ?? null;
        require_once '../app/views/checkout/success.php';
    }
}
