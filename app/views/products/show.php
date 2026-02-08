<?php include '../app/views/layout/header.php'; ?>

<div class="mb-4">
    <a href="index.php?action=index" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left"></i> Retour au catalogue
    </a>
</div>

<div class="card border-0 shadow-sm p-lg-4">
    
    <div class="card-body">
        <div class="row g-lg-5">
            
            <div class="col-md-6 border-end">
                <div class="product-gallery">
                    <?php if (!empty($product['images'])): ?>
                        <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner shadow-sm rounded-4 overflow-hidden mb-3 position-relative">
                                <?php foreach ($product['images'] as $index => $img): ?>
                                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                        <div class="d-flex align-items-center justify-content-center bg-white"
                                            style="height: 450px;">
                                            <img src="<?= $img['url'] ?>" class="img-fluid"
                                                alt="<?= htmlspecialchars($img['texte_alt'] ?? $product['designation']) ?>"
                                                style="max-height: 400px; object-fit: contain;">
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                
                                <div class="position-absolute bottom-0 end-0 m-3 d-none d-md-block" style="z-index: 10;">
                                    <div class="bg-white rounded-circle shadow-sm p-2" style="cursor: pointer;">
                                        <i class="bi bi-search" style="font-size: 1.2rem; color: #333;"></i>
                                    </div>
                                </div>
                            </div>

                            <?php if (count($product['images']) > 1): ?>
                                
                                <div
                                    class="thumb-scroll-container d-flex gap-2 pb-2 overflow-auto mb-3 justify-content-md-center scroll-area">
                                    <?php foreach ($product['images'] as $index => $img): ?>
                                        <div class="thumb-item <?= $index === 0 ? 'active' : '' ?>"
                                            data-bs-target="#productCarousel" data-bs-slide-to="<?= $index ?>"
                                            style="cursor: pointer; flex: 0 0 80px;">
                                            <img src="<?= $img['url'] ?>"
                                                class="img-thumbnail rounded-3 <?= $index === 0 ? 'active-thumb' : '' ?>"
                                                style="width: 80px; height: 80px; object-fit: contain; background: white; border-color: #dee2e6;">
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel"
                                    data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
                                    <span class="visually-hidden">Précédent</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#productCarousel"
                                    data-bs-slide="next">
                                    <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
                                    <span class="visually-hidden">Suivant</span>
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                            style="height: 450px;">
                            <i class="bi bi-image text-muted" style="font-size: 5rem;"></i>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="col-md-6">
                <div class="ps-lg-3">
                    <div class="mb-2">
                        <span class="badge bg-eb-navy rounded-pill px-3 py-2"
                            style="background-color: var(--eb-navy);"><?= htmlspecialchars($product['nomCategorie'] ?? 'N/A') ?></span>
                        <span
                            class="ms-2 text-muted fw-bold"><?= htmlspecialchars($product['nomMarque'] ?? 'N/A') ?></span>
                    </div>

                    <h1 class="h2 fw-bold mb-3" style="color: var(--eb-navy);">
                        <?= htmlspecialchars($product['designation']) ?>
                    </h1>

                    <div class="d-flex align-items-baseline mb-4">
                        <span class="display-6 fw-bold me-3"
                            style="color: var(--eb-red);"><?= number_format($product['prixVente'], 2, ',', ' ') ?>
                            DH</span>
                    </div>

                    <div class="stock-status mb-4">
                        <?php if ($product['quantiteStock'] > 0): ?>
                            <span class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> En Stock</span>
                        <?php else: ?>
                            <span class="text-danger fw-bold"><i class="bi bi-x-circle-fill"></i> Rupture de stock</span>
                        <?php endif; ?>
                    </div>

                    <div class="mb-5">
                        <form action="index.php?controller=cart&action=add" method="POST">
                            <input type="hidden" name="id_produit" value="<?= $product['id_produit'] ?>">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="input-group input-group-lg border rounded-pill overflow-hidden">
                                        <button class="btn btn-outline-secondary border-0 px-3" type="button"
                                            onclick="this.nextElementSibling.stepDown()">-</button>
                                        <input type="number" name="quantite"
                                            class="form-control text-center border-0 fw-bold" value="1" min="1"
                                            max="<?= $product['quantiteStock'] ?>">
                                        <button class="btn btn-outline-secondary border-0 px-3" type="button"
                                            onclick="this.previousElementSibling.stepUp()">+</button>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <button type="submit" class="btn btn-eb-red btn-lg w-100 py-3 rounded-pill fw-bold"
                                        <?= $product['quantiteStock'] <= 0 ? 'disabled' : '' ?>>
                                        <i class="bi bi-cart-plus me-2"></i> AJOUTER AU PANIER
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="product-description border-top pt-4">
                        <h5 class="fw-bold mb-3">Description</h5>
                        <p class="text-muted" style="line-height: 1.8;">
                            <?= nl2br(htmlspecialchars($product['description'])) ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        
        <?php if (!empty($product['caracteristiques'])): ?>
            <div class="mt-5 border-top pt-5">
                <h4 class="fw-bold mb-4" style="color: var(--eb-navy);"><i class="bi bi-list-task me-2"></i> Fiche technique
                </h4>
                <div class="row">
                    <div class="col-lg-8">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <tbody>
                                    <?php foreach ($product['caracteristiques'] as $char): ?>
                                        <tr>
                                            <th class="w-25 border-end py-3"><?= htmlspecialchars($char['caracteristique']) ?>
                                            </th>
                                            <td class="ps-4 py-3"><?= htmlspecialchars($char['value_caracteristique']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .thumb-scroll-container::-webkit-scrollbar {
        height: 4px;
    }

    .thumb-scroll-container::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .thumb-scroll-container::-webkit-scrollbar-thumb {
        background: var(--eb-navy);
        border-radius: 10px;
    }

    .scroll-area {
        scrollbar-width: thin;
        scrollbar-color: var(--eb-navy) #f1f1f1;
    }

    .border-eb-red,
    .active-thumb {
        border: 2px solid #0d6efd !important;
        opacity: 1 !important;
    }

    .thumb-item img {
        transition: all 0.2s;
        opacity: 0.6;
    }

    .thumb-item:hover img {
        opacity: 1;
    }

    /* Indicator for active thumbnail could be added via JS if needed, but let's stick to CSS/HTML basics first */
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var productCarousel = document.getElementById('productCarousel');
        if (productCarousel) {
            productCarousel.addEventListener('slide.bs.carousel', function (e) {
                var thumbnails = document.querySelectorAll('.thumb-item img');
                thumbnails.forEach(function (img, index) {
                    if (index === e.to) {
                        img.classList.add('active-thumb');
                    } else {
                        img.classList.remove('active-thumb');
                    }
                });
            });
        }
    });
</script>

<?php include '../app/views/layout/footer.php'; ?>