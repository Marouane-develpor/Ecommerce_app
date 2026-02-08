<?php include '../app/views/layout/header.php'; ?>

<div class="row justify-content-center py-5">
    <div class="col-md-7 text-center">
        <div class="card border-0 shadow-lg p-5">
            <div class="mb-4">
                <i class="bi bi-check-circle-fill text-success display-1"></i>
            </div>
            <h1 class="fw-bold mb-3" style="color: var(--eb-navy);">Merci pour votre commande !</h1>
            <p class="lead mb-4">Votre commande <span class="fw-bold text-eb-red">#
                    <?= htmlspecialchars($orderId) ?>
                </span> a été enregistrée avec succès.</p>

            <div class="bg-light p-4 rounded mb-5 text-start">
                <h6 class="fw-bold mb-3 text-eb-navy uppercase">Prochaines étapes :</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><i class="bi bi-envelope me-2 text-success"></i> Vous recevrez un e-mail de
                        confirmation sous peu.</li>
                    <li class="mb-2"><i class="bi bi-telephone me-2 text-success"></i> Un conseiller pourra vous appeler
                        pour confirmer la livraison.</li>
                    <li><i class="bi bi-truck me-2 text-success"></i> La livraison sera effectuée dans un délai de 24h à
                        48h.</li>
                </ul>
            </div>

            <div class="d-flex justify-content-center gap-3">
                <a href="index.php" class="btn btn-eb-navy btn-lg px-4 rounded-pill text-white"
                    style="background-color: var(--eb-navy);">
                    <i class="bi bi-house-door me-2"></i>Retour à l'accueil
                </a>
                <a href="#" class="btn btn-outline-primary btn-lg px-4 rounded-pill">
                    <i class="bi bi-bag-check me-2"></i>Suivre ma commande
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .text-eb-red {
        color: var(--eb-red);
    }
</style>

<?php include '../app/views/layout/footer.php'; ?>