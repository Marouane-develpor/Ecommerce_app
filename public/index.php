<?php
session_start();

require_once '../app/core/Autoloader.php';

use app\controllers\HomeController;
use app\controllers\ProductController;
use app\controllers\AdminProductController;
use app\controllers\AuthController;
use app\controllers\CartController;
use app\controllers\CheckoutController;
use app\controllers\OrderController;

$controllerParam = $_GET['controller'] ?? null;
$action = $_GET['action'] ?? 'index';
$isAdmin = isset($_GET['admin']) && $_GET['admin'] == 1;
$id = $_GET['id'] ?? null;

if ($isAdmin) {
    $controller = new AdminProductController();
} elseif ($controllerParam === 'product') {
    $controller = new ProductController();
} elseif ($controllerParam === 'home') {
    $controller = new HomeController();
} elseif ($controllerParam === 'auth') {
    $controller = new AuthController();
} elseif ($controllerParam === 'cart') {
    $controller = new CartController();
} elseif ($controllerParam === 'checkout') {
    $controller = new CheckoutController();
} elseif ($controllerParam === 'order') {
    $controller = new OrderController();
} else {
        if (isset($_GET['action']) && $_GET['action'] !== 'index') {
                $controller = new ProductController();
    } elseif (isset($_GET['cat']) || isset($_GET['brand']) || isset($_GET['q'])) {
                $controller = new ProductController();
    } else {
                $controller = new HomeController();
    }
}


switch ($action) {
    case 'index':
        $controller->index();
        break;
    case 'show':
        if (method_exists($controller, 'show')) {
            $controller->show($id);
        } else {
            header('Location: index.php');
        }
        break;
    case 'create':
    case 'store':
    case 'edit':
    case 'update':
    case 'delete':
    case 'login':
    case 'register':
    case 'handleLogin':
    case 'handleRegister':
    case 'logout':
    case 'promotions':
    case 'add':
    case 'remove':
    case 'clear':
    case 'process':
    case 'success':
        if (method_exists($controller, $action)) {
            if ($id) {
                $controller->$action($id);
            } else {
                $controller->$action();
            }
        } else {
            header('Location: index.php');
        }
        break;
    default:
        $controller->index();
        break;
}
