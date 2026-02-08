<?php include '../app/views/layout/header.php'; ?>

<div class="row">
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3" style="color: var(--eb-navy);">Filtrer par</h5>

                <h6 class="fw-bold mt-4 mb-3 small text-uppercase text-muted">Catégories</h6>
                <div class="list-group list-group-flush mb-4">
                    <a href="index.php?controller=product&action=index"
                        class="list-group-item list-group-item-action border-0 px-0 py-2">
                        Toutes les catégories
                    </a>
                    <?php foreach ($categories as $cat): ?>
                        <a href="index.php?controller=product&action=index&cat=<?= $cat['id_categorie'] ?>"
                            class="list-group-item list-group-item-action border-0 px-0 py-2">
                            <?= htmlspecialchars($cat['nomCategorie']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <h6 class="fw-bold mt-4 mb-3 small text-uppercase text-muted">Marques</h6>
                <div class="list-group list-group-flush">
                    <a href="index.php?controller=product&action=index"
                        class="list-group-item list-group-item-action border-0 px-0 py-2">
                        Toutes les marques
                    </a>
                    <?php foreach ($marques as $marque): ?>
                        <a href="index.php?controller=product&action=index&brand=<?= $marque['id_marque'] ?>"
                            class="list-group-item list-group-item-action border-0 px-0 py-2">
                            <?= htmlspecialchars($marque['nomMarque']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <div class="mt-4">
                    <a href="index.php?controller=product&action=index"
                        class="btn btn-outline-secondary w-100 btn-sm rounded-pill">Effacer
                        tout</a>
                </div>
            </div>
        </div>
    </div>

    
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm">
            <h1 class="h4 mb-0 fw-bold" style="color: var(--eb-red);"><i class="bi bi-lightning-fill me-2"></i>Nos
                Promotions</h1>
            <div class="text-muted small">
                <?= count($products) ?> produits en promotion
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php if (empty($products)): ?>
                <div class="col-12 text-center py-5 bg-white rounded shadow-sm">
                    <i class="bi bi-megaphone text-muted" style="font-size: 3rem;"></i>
                    <p class="mt-3 fs-5">Aucune promotion en cours pour le moment.</p>
                    <a href="index.php?controller=product&action=index" class="btn btn-eb-red px-4 rounded-pill">Voir le
                        catalogue</a>
                </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0 product-card">
                            <span class="position-absolute top-0 start-0 m-3 badge bg-eb-red px-2 py-1 rounded"
                                style="z-index: 5; background-color: var(--eb-red);">-
                                <?= $product['valeur_discount'] ?>%
                            </span>
                            <div class="position-relative p-3 text-center">
                                <a href="index.php?controller=product&action=show&id=<?= $product['id_produit'] ?>">
                                    <?php if ($product['image_url']): ?>
                                        <img src="<?= $product['image_url'] ?>" class="card-img-top"
                                            alt="<?= htmlspecialchars($product['designation']) ?>"
                                            style="height: 180px; object-fit: contain; background: white;">
                                    <?php else: ?>
                                        <div class="bg-light d-flex align-items-center justify-content-center"
                                            style="height: 180px;">
                                            <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                        </div>
                                    <?php endif; ?>
                                </a>
                            </div>
                            <div class="card-body pt-0 text-center">
                                <small class="text-muted text-uppercase mb-1 d-block">
                                    <?= htmlspecialchars($product['nomMarque'] ?? 'Marque') ?>
                                </small>
                                <h6 class="card-title fw-bold mb-2 h-set-2line">
                                    <a href="index.php?controller=product&action=show&id=<?= $product['id_produit'] ?>"
                                        class="text-decoration-none text-dark hover-eb-red">
                                        <?= htmlspecialchars($product['designation']) ?>
                                    </a>
                                </h6>
                                <div class="mb-3">
                                    <span class="h5 fw-bold" style="color: var(--eb-red);">
                                        <?= number_format($product['prixVente'], 2, ',', ' ') ?>
                                        DH
                                    </span>
                                </div>
                                <a href="index.php?controller=cart&action=add&id=<?= $product['id_produit'] ?>"
                                    class="btn btn-eb-red w-100 rounded-pill">
                                    <i class="bi bi-cart-plus me-2"></i>Ajouter au panier
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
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
</style>

<?php include '../app/views/layout/footer.php'; ?>