<?php
use app\models\Cart;
use app\models\config\dataBase;

$db_nav = dataBase::getCon();
$categories_nav = $db_nav->query("SELECT * FROM categories")->fetchAll(\PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bousfiha Electro | Meilleur prix au Maroc</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="family">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --eb-red: #e30613;
            --eb-navy: #1e2d7d;
            --eb-dark: #121a44;
            --eb-grey: #f4f7f6;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--eb-grey);
            color: #333;
        }

        /* Top Bar */
        .top-bar {
            background-color: var(--eb-grey);
            font-size: 0.85rem;
            padding: 5px 0;
            border-bottom: 1px solid #ddd;
        }

        .top-bar a {
            color: #666;
            text-decoration: none;
        }

        /* Main Header */
        .main-header {
            background-color: var(--eb-navy);
            padding: 20px 0;
            color: white;
        }

        .header-logo img {
            max-height: 50px;
        }

        .search-container .input-group {
            border-radius: 5px;
            overflow: hidden;
        }

        .search-container .btn-red {
            background-color: var(--eb-red);
            color: white;
            border: none;
            padding: 0 25px;
        }

        .search-container .btn-red:hover {
            background-color: #c40510;
        }

        .header-icons .nav-link {
            color: white;
            text-align: center;
            font-size: 0.9rem;
            padding: 0 10px;
        }

        .header-icons .bi {
            font-size: 1.5rem;
            display: block;
        }

        .header-icons .badge-red {
            background-color: var(--eb-red);
            font-size: 0.65rem;
        }

        /* Nav Bar */
        .nav-categories {
            background-color: white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .nav-categories .nav-link {
            color: var(--eb-navy);
            font-weight: 500;
            text-transform: uppercase;
            font-size: 0.9rem;
            padding: 15px 20px;
        }

        .nav-categories .nav-link:hover {
            color: var(--eb-red);
        }

        .nav-categories .nav-link.red-link {
            color: var(--eb-red);
        }

        /* Custom Cards & Buttons */
        .card {
            transition: transform 0.2s;
            border: 1px solid #eee;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
        }

        .btn-eb-red {
            background-color: var(--eb-red);
            color: white;
            border: none;
        }

        .btn-eb-red:hover {
            background-color: #c40510;
            color: white;
        }

        .list-group-item.active-eb {
            background-color: var(--eb-red) !important;
            border-color: var(--eb-red) !important;
            color: white !important;
        }

        .hover-white:hover {
            color: white !important;
        }
    </style>
</head>

<body>
    
    <div class="top-bar d-none d-lg-block">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <span class="me-3"><i class="bi bi-telephone"></i> +212 5XX XX XX XX</span>
                </div>
                <div class="col-md-6 text-end text-uppercase">
                    <a href="#" class="me-3">Besoin d'aide ?</a>
                </div>
            </div>
        </div>
    </div>

    
    <header class="main-header sticky-top">
        <div class="container">
            <div class="row align-items-center">
                
                <div class="col-lg-3 col-6">
                    <a href="index.php" class="header-logo">
                        <h2 class="mb-0 fw-bold text-white">BOUSFIHA</h2>
                        <small class="text-white-50">ELECTRO</small>
                    </a>
                </div>

                
                <div class="col-lg-6 d-none d-lg-block">
                    <form action="index.php" method="GET" class="search-container">
                        <input type="hidden" name="controller" value="product">
                        <input type="hidden" name="action" value="index">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control border-0 py-2"
                                placeholder="Rechercher un produit, une marque..."
                                value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                            <button class="btn btn-red" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>

                
                <div class="col-lg-3 col-6 text-end">
                    <div class="header-icons d-flex justify-content-end align-items-center">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <div class="dropdown">
                                <button class="btn nav-link dropdown-toggle border-0" type="button" id="userDropdown"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-person-check-fill d-inline d-lg-block mx-lg-auto"></i>
                                    <span><?= htmlspecialchars($_SESSION['user_prenom']) ?></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                                    <li><a class="dropdown-item py-2" href="#"><i class="bi bi-person me-2"></i>Mon
                                            Profil</a></li>
                                    <li><a class="dropdown-item py-2" href="index.php?controller=order&action=index"><i
                                                class="bi bi-bag-check me-2"></i>Mes Commandes</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2 text-danger fw-bold"
                                            href="index.php?controller=auth&action=logout">
                                            <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <a href="index.php?controller=auth&action=login" class="nav-link">
                                <i class="bi bi-person"></i>
                                <span>Connexion</span>
                            </a>
                        <?php endif; ?>

                        <a href="index.php?controller=cart&action=index" class="nav-link position-relative ms-3">
                            <i class="bi bi-cart3"></i>
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill badge-red"
                                id="cart-badge">
                                <?= Cart::getCount() ?>
                            </span>
                            <span>Panier</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    
    <nav class="nav-categories d-none d-lg-block mb-4">
        <div class="container">
            <ul class="nav justify-content-center">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownCategories" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Parcourir les catégories
                    </a>
                    <ul class="dropdown-menu shadow border-0" aria-labelledby="navbarDropdownCategories">
                        <?php foreach ($categories_nav as $cat): ?>
                            <li><a class="dropdown-item"
                                    href="index.php?controller=product&action=index&cat=<?= $cat['id_categorie'] ?>"><?= htmlspecialchars($cat['nomCategorie']) ?></a>
                            </li>
                        <?php endforeach; ?>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item fw-bold" href="index.php?controller=product&action=index">Toutes les
                                catégories</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?controller=home&action=index">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?controller=product&action=index">Tous les produits</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link red-link fw-bold"
                        href="index.php?controller=product&action=promotions">Promotions</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container pb-5 mt-4">