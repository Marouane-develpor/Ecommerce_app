<?php include '../app/views/layout/header.php'; ?>

<div class="row">
    <div class="col-12 text-center mb-5">
        <h1 class="fw-bold display-6" style="color: var(--eb-navy);">Votre Panier</h1>
        <p class="text-muted">Récapitulatif de votre sélection</p>
    </div>
</div>

<?php if (empty($items)): ?>
    <div class="row justify-content-center">
        <div class="col-md-6 text-center py-5 bg-white rounded shadow-sm">
            <i class="bi bi-cart-x text-muted" style="font-size: 5rem;"></i>
            <h3 class="mt-4">Votre panier est vide</h3>
            <p class="text-muted mb-4">Il semble que vous n'ayez pas encore ajouté de produits à votre panier.</p>
            <a href="index.php?controller=product&action=index"
                class="btn btn-eb-red px-5 py-3 rounded-pill fw-bold">CONTINUER MES ACHATS</a>
        </div>
    </div>
<?php else: ?>
    <div class="row g-4">
        
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 border-0">Produit</th>
                                    <th class="py-3 border-0 text-center">Quantité</th>
                                    <th class="py-3 border-0 text-end">Prix</th>
                                    <th class="py-3 border-0 text-end pe-4">Total</th>
                                    <th class="py-3 border-0"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td class="ps-4 py-4 border-0">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-light rounded p-2 me-3" style="width: 80px; height: 80px;">
                                                    <img src="<?= $item['image_url'] ?: 'https://via.placeholder.com/80' ?>"
                                                        alt="<?= htmlspecialchars($item['designation']) ?>"
                                                        class="img-fluid h-100 w-100" style="object-fit: contain;">
                                                </div>
                                                <div>
                                                    <small class="text-muted text-uppercase mb-1 d-block">
                                                        <?= htmlspecialchars($item['nomMarque']) ?>
                                                    </small>
                                                    <h6 class="mb-0 fw-bold">
                                                        <?= htmlspecialchars($item['designation']) ?>
                                                    </h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 border-0 text-center" style="width: 150px;">
                                            <form action="index.php?controller=cart&action=update" method="POST"
                                                class="d-flex justify-content-center">
                                                <input type="hidden" name="id_produit" value="<?= $item['id_produit'] ?>">
                                                <div class="input-group input-group-sm" style="width: 110px;">
                                                    <button class="btn btn-outline-secondary border-2" type="button"
                                                        onclick="this.nextElementSibling.stepDown(); this.form.submit()">-</button>
                                                    <input type="number" name="quantite"
                                                        class="form-control text-center border-2"
                                                        value="<?= $item['quantite'] ?>" min="1"
                                                        max="<?= $item['quantiteStock'] ?>" onchange="this.form.submit()">
                                                    <button class="btn btn-outline-secondary border-2" type="button"
                                                        onclick="this.previousElementSibling.stepUp(); this.form.submit()">+</button>
                                                </div>
                                            </form>
                                        </td>
                                        <td class="py-4 border-0 text-end fw-bold">
                                            <?= number_format($item['prixVente'], 2, ',', ' ') ?> DH
                                        </td>
                                        <td class="py-4 border-0 text-end pe-4 fw-bold text-eb-red"
                                            style="color: var(--eb-red);">
                                            <?= number_format($item['sous_total'], 2, ',', ' ') ?> DH
                                        </td>
                                        <td class="py-4 border-0 text-center">
                                            <a href="index.php?controller=cart&action=remove&id=<?= $item['id_produit'] ?>"
                                                class="text-danger fs-5" title="Supprimer">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="index.php?controller=product&action=index" class="text-decoration-none text-muted fw-bold">
                    <i class="bi bi-arrow-left me-2"></i> CONTINUER MES ACHATS
                </a>
            </div>
        </div>

        
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4" style="color: var(--eb-navy);">Résumé de la commande</h5>

                    <div class="d-flex justify-content-between mb-3 text-muted">
                        <span>Sous-total</span>
                        <span>
                            <?= number_format($total, 2, ',', ' ') ?> DH
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 text-muted">
                        <span>Livraison</span>
                        <span class="text-success small fw-bold">GRATUIT</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4 mt-2">
                        <span class="h5 fw-bold">TOTAL</span>
                        <span class="h5 fw-bold" style="color: var(--eb-red);">
                            <?= number_format($total, 2, ',', ' ') ?> DH
                        </span>
                    </div>

                    <a href="index.php?controller=checkout&action=index"
                        class="btn btn-eb-red btn-lg w-100 rounded-pill fw-bold shadow mb-3">PASSER LA COMMANDE <i
                            class="bi bi-arrow-right ms-2"></i></a>

                    <div class="bg-light p-3 rounded mt-4">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-shield-check text-success fs-4 me-2"></i>
                            <span class="small fw-bold">Paiement 100% sécurisé</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-truck text-primary fs-4 me-2"></i>
                            <span class="small fw-bold">Livraison partout au Maroc</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include '../app/views/layout/footer.php'; ?>