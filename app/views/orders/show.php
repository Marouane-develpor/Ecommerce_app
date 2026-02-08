<?php require_once '../app/views/layout/header.php'; ?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-eb-navy">Détails de la commande</h2>
            <a href="index.php?controller=order&action=index" class="btn btn-outline-secondary rounded-pill btn-sm">
                <i class="bi bi-arrow-left me-2"></i>Retour à la liste
            </a>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 border-0">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <span class="text-muted small">Référence :</span>
                        <h5 class="fw-bold mb-0 text-eb-navy">
                            <?= $order['NumCommande'] ?>
                        </h5>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <span class="badge rounded-pill bg-primary px-3">
                            <?= ucfirst($order['statut']) ?>
                        </span>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Produit</th>
                                <th class="text-center">Prix</th>
                                <th class="text-center">Quantité</th>
                                <th class="text-end pe-4">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['items'] as $item): ?>
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <img src="<?= $item['image_url'] ?: 'https://via.placeholder.com/60' ?>"
                                                alt="<?= htmlspecialchars($item['designation']) ?>"
                                                class="rounded border me-3"
                                                style="width: 50px; height: 50px; object-fit: contain;">
                                            <span class="fw-bold small">
                                                <?= htmlspecialchars($item['designation']) ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="text-center small">
                                        <?= number_format($item['prixUnitaire'], 2, ',', ' ') ?> DH
                                    </td>
                                    <td class="text-center small">
                                        <?= $item['quantité'] ?>
                                    </td>
                                    <td class="text-end pe-4 fw-bold">
                                        <?= number_format($item['quantité'] * $item['prixUnitaire'], 2, ',', ' ') ?> DH
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="border-top">
                            <tr>
                                <td colspan="3" class="text-end py-3"><strong>TOTAL</strong></td>
                                <td class="text-end pe-4 py-3">
                                    <h4 class="fw-bold text-eb-red mb-0">
                                        <?= number_format($order['total'], 2, ',', ' ') ?> DH
                                    </h4>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white fw-bold py-3"><i class="bi bi-geo-alt me-2"></i>Adresse de
                        livraison</div>
                    <div class="card-body">
                        <h6 class="fw-bold mb-1">
                            <?= htmlspecialchars($order['nom_de_contact']) ?>
                        </h6>
                        <p class="text-muted small mb-0">
                            <?= htmlspecialchars($order['ville']) ?><br>
                            Maroc<br>
                            Tél :
                            <?= htmlspecialchars($order['tel'] ?? 'N/A') ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white fw-bold py-3"><i class="bi bi-credit-card me-2"></i>Paiement &
                        Statut</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <span class="text-muted small d-block">Méthode :</span>
                            <span class="fw-bold">
                                <?= strtoupper($order['mode_paiement']) ?>
                            </span>
                        </div>
                        <div>
                            <span class="text-muted small d-block">Commandée le :</span>
                            <span class="fw-bold">
                                <?= date('d F Y à H:i', strtotime($order['date_commande'])) ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../app/views/layout/footer.php'; ?>