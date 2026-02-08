<?php

namespace app\controllers;

use app\models\Order;

class OrderController
{
    private $orderModel;

    public function __construct()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
        $this->orderModel = new Order();
    }

    public function index()
    {
        $userId = $_SESSION['user_id'];
        $orders = $this->orderModel->getByUser($userId);

                foreach ($orders as &$order) {
            $items = $this->orderModel->getItems($order['id_commande']);
            $order['items'] = $items;
            $order['total'] = 0;
            foreach ($items as $item) {
                $order['total'] += $item['quantité'] * $item['prixUnitaire'];
            }
        }

        require_once '../app/views/orders/index.php';
    }

    public function show($id)
    {
        $order = $this->orderModel->getDetails($id);

                if (!$order || $order['id_utilisateur'] != $_SESSION['user_id']) {
            header('Location: index.php?controller=order&action=index');
            exit;
        }

        require_once '../app/views/orders/show.php';
    }
}
