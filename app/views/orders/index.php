<?php require_once '../app/views/layout/header.php'; ?>

<div class="row">
    <div class="col-12 mb-4">
        <h2 class="fw-bold text-eb-navy">Mes Commandes</h2>
        <p class="text-muted">Consultez l'historique et l'état de vos commandes.</p>
    </div>

    <div class="col-12">
        <?php if (empty($orders)): ?>
            <div class="card border-0 shadow-sm text-center py-5">
                <div class="card-body">
                    <i class="bi bi-bag-x fs-1 text-muted mb-3 d-block"></i>
                    <h4>Vous n'avez pas encore passé de commande.</h4>
                    <p class="text-muted mb-4">Découvrez nos produits et faites votre premier achat !</p>
                    <a href="index.php?controller=product&action=index" class="btn btn-eb-red px-4 rounded-pill">
                        Parcourir les produits
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="accordion shadow-sm border-0" id="ordersAccordion">
                <?php foreach ($orders as $index => $order): ?>
                    <div class="accordion-item border-0 mb-3 rounded shadow-sm overflow-hidden">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $index === 0 ? '' : 'collapsed' ?> py-3" type="button"
                                data-bs-toggle="collapse" data-bs-target="#order-<?= $order['id_commande'] ?>">
                                <div class="container-fluid p-0">
                                    <div class="row align-items-center">
                                        <div class="col-md-3">
                                            <span class="d-block small text-muted">Référence</span>
                                            <span class="fw-bold">
                                                <?= $order['NumCommande'] ?>
                                            </span>
                                        </div>
                                        <div class="col-md-3">
                                            <span class="d-block small text-muted">Date</span>
                                            <span class="fw-bold">
                                                <?= date('d/m/Y', strtotime($order['date_commande'])) ?>
                                            </span>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="d-block small text-muted">Statut</span>
                                            <?php
                                            $statusClasses = [
                                                'en_attente' => 'bg-warning text-dark',
                                                'en_cours' => 'bg-info text-white',
                                                'livrée' => 'bg-success text-white',
                                                'annulée' => 'bg-danger text-white',
                                                'payé' => 'bg-primary text-white'
                                            ];
                                            $statusLabels = [
                                                'en_attente' => 'En attente',
                                                'en_cours' => 'En cours',
                                                'livrée' => 'Livrée',
                                                'annulée' => 'Annulée',
                                                'payé' => 'Payée'
                                            ];
                                            ?>
                                            <span
                                                class="badge rounded-pill <?= $statusClasses[$order['statut']] ?? 'bg-secondary text-white' ?>">
                                                <?= $statusLabels[$order['statut']] ?? $order['statut'] ?>
                                            </span>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="d-block small text-muted">Mode Paiement</span>
                                            <span class="badge bg-light text-dark border">
                                                <?= strtoupper($order['mode_paiement']) ?>
                                            </span>
                                        </div>
                                        <div class="col-md-2 text-md-end mt-2 mt-md-0">
                                            <span class="d-block small text-muted">Total</span>
                                            <span class="fw-bold text-eb-red">
                                                <?= number_format($order['total'], 2, ',', ' ') ?> DH
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </button>
                        </h2>
                        <div id="order-<?= $order['id_commande'] ?>"
                            class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>"
                            data-bs-parent="#ordersAccordion">
                            <div class="accordion-body bg-white pt-0">
                                <hr class="mt-0">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h6 class="fw-bold mb-3">Articles commandés</h6>
                                        <?php foreach ($order['items'] as $item): ?>
                                            <div class="d-flex align-items-center mb-3">
                                                <img src="<?= $item['image_url'] ?: 'https://via.placeholder.com/60' ?>"
                                                    alt="<?= htmlspecialchars($item['designation']) ?>" class="rounded border"
                                                    style="width: 50px; height: 50px; object-fit: contain;">
                                                <div class="ms-3">
                                                    <div class="fw-bold small">
                                                        <?= htmlspecialchars($item['designation']) ?>
                                                    </div>
                                                    <div class="text-muted xsmall">Qté:
                                                        <?= $item['quantité'] ?> ×
                                                        <?= number_format($item['prixUnitaire'], 2, ',', ' ') ?> DH
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="col-md-4 border-start">
                                        <h6 class="fw-bold mb-2">Adresse de livraison</h6>
                                        <p class="small text-muted mb-3">
                                            <i class="bi bi-person me-2"></i>
                                            <?= htmlspecialchars($order['nom_de_contact']) ?><br>
                                            <i class="bi bi-geo-alt me-2"></i>
                                            <?= htmlspecialchars($order['ville']) ?>
                                        </p>
                                        <div class="d-grid mt-4">
                                            <a href="index.php?controller=order&action=show&id=<?= $order['id_commande'] ?>"
                                                class="btn btn-outline-eb-navy btn-sm rounded-pill">
                                                Voir les détails complets
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .accordion-button:not(.collapsed) {
        background-color: #f8f9fa;
        color: inherit;
        box-shadow: none;
    }

    .accordion-button:focus {
        box-shadow: none;
        border-color: rgba(0, 0, 0, .125);
    }

    .xsmall {
        font-size: 0.75rem;
    }

    .btn-outline-eb-navy {
        color: var(--eb-navy);
        border-color: var(--eb-navy);
    }

    .btn-outline-eb-navy:hover {
        background-color: var(--eb-navy);
        color: white;
    }
</style>

<?php require_once '../app/views/layout/footer.php'; ?>