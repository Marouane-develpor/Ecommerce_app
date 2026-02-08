<?php include '../app/views/layout/header.php'; ?>


<div class="row mb-5">
    <div class="col-12">
        <div id="heroCarousel" class="carousel slide carousel-fade shadow-lg rounded overflow-hidden"
            data-bs-ride="carousel">
            
            <div class="carousel-indicators">
                <?php foreach ($ads as $index => $ad): ?>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $index ?>"
                        class="<?= $index === 0 ? 'active' : '' ?>" aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
                        aria-label="Slide <?= $index + 1 ?>"></button>
                <?php endforeach; ?>
            </div>

            <div class="carousel-inner">
                <?php if (!empty($ads)): ?>
                    <?php foreach ($ads as $index => $ad): ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>" data-bs-interval="5000">
                            <div class="hero-slide-wrapper position-relative" style="height: 400px; 
                                       background-image: linear-gradient(to right, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.2) 100%), url('<?= htmlspecialchars($ad['url']) ?>');
                                       background-size: cover;
                                       background-position: center;
                                       border-radius: 12px;">
                                <div class="container h-100 d-flex align-items-center">
                                    <div class="col-lg-6 text-white position-relative" style="z-index: 5;">
                                        <span class="badge bg-eb-red px-3 py-2 rounded-pill mb-3 shadow-sm">OFFRE
                                            SPÉCIALE</span>
                                        <h1 class="display-4 fw-bold mb-3"><?= htmlspecialchars($ad['nom']) ?></h1>
                                        <p class="lead mb-4 op-90">Découvrez nos offres exceptionnelles et des produits de haute
                                            qualité séléctionnés pour vous.</p>
                                        <a href="index.php?controller=product&action=index"
                                            class="btn btn-eb-red btn-lg px-5 py-3 rounded-pill fw-bold shadow hover-scale">
                                            VOIR LE CATALOGUE <i class="bi bi-arrow-right ms-2"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    
                    <div class="carousel-item active">
                        <div class="hero-slide-wrapper p-5 text-center text-white"
                            style="height: 500px; background: var(--eb-navy);">
                            <h1 class="display-4 fw-bold">Bienvenue chez ElectroBousfiha</h1>
                            <p class="lead">Le meilleur de l'électroménager au Maroc.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon rounded-circle bg-dark bg-opacity-25 p-3"
                    aria-hidden="true"></span>
                <span class="visually-hidden">Précédent</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon rounded-circle bg-dark bg-opacity-25 p-3"
                    aria-hidden="true"></span>
                <span class="visually-hidden">Suivant</span>
            </button>
        </div>
    </div>
</div>


<div class="mb-5">
    <h3 class="fw-bold mb-4 text-center" style="color: var(--eb-navy);">Explorer par catégories</h3>
    <div class="row justify-content-center text-center g-4">
        <?php foreach ($categories as $cat): ?>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="index.php?controller=product&action=index&cat=<?= $cat['id_categorie'] ?>"
                    class="text-decoration-none text-dark d-block">
                    <div class="bg-white p-3 rounded-circle shadow-sm hover-up mx-auto mb-3 d-flex align-items-center justify-content-center"
                        style="width: 120px; height: 120px; transition: transform 0.3s; overflow: hidden;">
                        <?php if (!empty($cat['image'])): ?>
                            <img src="<?= $cat['image'] ?>" alt="<?= htmlspecialchars($cat['nomCategorie']) ?>"
                                style="width: 100%; height: 100%; object-fit: contain;">
                        <?php else: ?>
                            <i class="bi bi-device-ssd fs-1 text-primary" style="color: var(--eb-navy) !important;"></i>
                        <?php endif; ?>
                    </div>
                    <p class="fw-bold small mb-0">
                        <?= htmlspecialchars($cat['nomCategorie']) ?>
                    </p>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>


<div class="mb-5 py-5 section-promo rounded" style="background-color: #fff4f4;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4 px-3">
            <div>
                <h3 class="fw-bold mb-0" style="color: var(--eb-red);"><i class="bi bi-lightning-fill me-2"></i>Nos
                    Meilleures Offres</h3>
                <p class="text-muted mb-0">Profitez de remises exceptionnelles cette semaine</p>
            </div>
            <a href="index.php?controller=product&action=index" class="text-eb-red fw-bold text-decoration-none"
                style="color: var(--eb-red);">Voir tout <i class="bi bi-chevron-right"></i></a>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 px-3">
            <?php foreach ($promoProducts as $product): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 product-card">
                        <span class="position-absolute top-0 start-0 m-3 badge bg-eb-red px-2 py-1 rounded"
                            style="z-index: 5; background-color: var(--eb-red);">-
                            <?= $product['valeur_discount'] ?>%
                        </span>
                        <div class="position-relative p-3">
                            <a href="index.php?controller=product&action=show&id=<?= $product['id_produit'] ?>">
                                <img src="<?= $product['image_url'] ?: 'https://via.placeholder.com/200' ?>"
                                    class="card-img-top" alt="<?= htmlspecialchars($product['designation']) ?>"
                                    style="height: 180px; object-fit: contain;">
                            </a>
                        </div>
                        <div class="card-body pt-0 text-center">
                            <h6 class="card-title fw-bold mb-2 h-set-2line">
                                <a href="index.php?controller=product&action=show&id=<?= $product['id_produit'] ?>"
                                    class="text-decoration-none text-dark hover-eb-red">
                                    <?= htmlspecialchars($product['designation']) ?>
                                </a>
                            </h6>
                            <div class="mb-3">
                                <span class="h5 fw-bold" style="color: var(--eb-red);">
                                    <?= number_format($product['prixVente'], 2, ',', ' ') ?> DH
                                </span>
                            </div>
                            <div class="d-flex">
                                <a href="index.php?controller=cart&action=add&id=<?= $product['id_produit'] ?>"
                                    class="btn btn-eb-red w-100 rounded-pill" title="Ajouter au panier">
                                    <i class="bi bi-cart-plus me-2"></i>Ajouter au panier
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>


<div class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h3 class="fw-bold mb-0" style="color: var(--eb-navy);">Nouveautés</h3>
            <p class="text-muted mb-0">Derniers produits ajoutés au catalogue</p>
        </div>
        <a href="index.php?controller=product&action=index" class="fw-bold text-decoration-none"
            style="color: var(--eb-navy);">Voir tout <i class="bi bi-chevron-right"></i></a>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
        <?php foreach ($newArrivals as $product): ?>
            <div class="col">
                <div class="card h-100 shadow-sm border-0 product-card">
                    <div class="position-relative p-3">
                        <a href="index.php?controller=product&action=show&id=<?= $product['id_produit'] ?>">
                            <img src="<?= $product['image_url'] ?: 'https://via.placeholder.com/200' ?>"
                                class="card-img-top" alt="<?= htmlspecialchars($product['designation']) ?>"
                                style="height: 180px; object-fit: contain;">
                        </a>
                    </div>
                    <div class="card-body pt-0 text-center">
                        <small class="text-muted text-uppercase mb-1 d-block">
                            <?= htmlspecialchars($product['nomMarque']) ?>
                        </small>
                        <h6 class="card-title fw-bold mb-2 h-set-2line">
                            <a href="index.php?controller=product&action=show&id=<?= $product['id_produit'] ?>"
                                class="text-decoration-none text-dark hover-eb-red">
                                <?= htmlspecialchars($product['designation']) ?>
                            </a>
                        </h6>
                        <div class="mb-3">
                            <span class="h5 fw-bold" style="color: var(--eb-navy);">
                                <?= number_format($product['prixVente'], 2, ',', ' ') ?> DH
                            </span>
                        </div>
                        <div class="d-flex">
                            <a href="index.php?controller=cart&action=add&id=<?= $product['id_produit'] ?>"
                                class="btn btn-eb-navy w-100 rounded-pill text-white"
                                style="background-color: var(--eb-navy);" title="Ajouter au panier">
                                <i class="bi bi-cart-plus me-2"></i>Ajouter au panier
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>


<div class="mb-5 py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h3 class="fw-bold mb-0" style="color: var(--eb-navy);">Produits Populaires</h3>
                <p class="text-muted mb-0">Les articles les plus demandés du moment</p>
            </div>
            <a href="index.php?controller=product&action=index" class="fw-bold text-decoration-none"
                style="color: var(--eb-navy);">Voir tout <i class="bi bi-chevron-right"></i></a>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            <?php foreach ($popularProducts as $product): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 product-card">
                        <div class="position-relative p-3">
                            <a href="index.php?controller=product&action=show&id=<?= $product['id_produit'] ?>">
                                <img src="<?= $product['image_url'] ?: 'https://via.placeholder.com/200' ?>"
                                    class="card-img-top" alt="<?= htmlspecialchars($product['designation']) ?>"
                                    style="height: 180px; object-fit: contain;">
                            </a>
                        </div>
                        <div class="card-body pt-0 text-center">
                            <small class="text-muted text-uppercase mb-1 d-block">
                                <?= htmlspecialchars($product['nomMarque']) ?>
                            </small>
                            <h6 class="card-title fw-bold mb-2 h-set-2line">
                                <a href="index.php?controller=product&action=show&id=<?= $product['id_produit'] ?>"
                                    class="text-decoration-none text-dark hover-eb-red">
                                    <?= htmlspecialchars($product['designation']) ?>
                                </a>
                            </h6>
                            <div class="mb-3">
                                <span class="h5 fw-bold" style="color: var(--eb-navy);">
                                    <?= number_format($product['prixVente'], 2, ',', ' ') ?> DH
                                </span>
                            </div>
                            <div class="d-flex">
                                <a href="index.php?controller=cart&action=add&id=<?= $product['id_produit'] ?>"
                                    class="btn btn-eb-navy w-100 rounded-pill text-white"
                                    style="background-color: var(--eb-navy);" title="Ajouter au panier">
                                    <i class="bi bi-cart-plus me-2"></i>Ajouter au panier
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>


<div class="mb-5 py-5 border-top border-bottom">
    <h4 class="fw-bold mb-5 text-center" style="color: var(--eb-navy);">Nos plus grandes marques</h4>
    <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 g-4 align-items-center opacity-75">
        <?php foreach ($marques as $marque): ?>
            <div class="col text-center px-4">
                <h5 class="fw-bold text-muted">
                    <?= htmlspecialchars($marque['nomMarque']) ?>
                </h5>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
    .h-set-2line {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        height: 3rem;
    }

    .product-card {
        transition: transform 0.2s;
    }

    .product-card:hover {
        transform: scale(1.02);
    }

    .hover-eb-red:hover {
        color: var(--eb-red) !important;
    }

    .hover-up:hover {
        transform: translateY(-10px);
        background-color: #eee !important;
    }
</style>

<?php include '../app/views/layout/footer.php'; ?>