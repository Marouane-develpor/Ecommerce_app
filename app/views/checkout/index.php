<?php include '../app/views/layout/header.php'; ?>

<div class="row py-5">
    <div class="col-lg-8">
        
        <div class="d-lg-none mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Résumé de la commande</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Articles (
                            <?= count($cartItems) ?>)
                        </span>
                        <span class="fw-bold">
                            <?= number_format($total, 2, ',', ' ') ?> DH
                        </span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="h5 fw-bold text-eb-navy">Total</span>
                        <span class="h5 fw-bold text-eb-red">
                            <?= number_format($total, 2, ',', ' ') ?> DH
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-lg mb-4">
            <div class="card-header bg-white py-3">
                <h4 class="mb-0 fw-bold"><i class="bi bi-geo-alt me-2 text-eb-red"></i>Informations de Livraison</h4>
            </div>
            <div class="card-body p-4">
                <form action="index.php?controller=checkout&action=process" method="POST">

                    <?php if (!empty($userAddresses)): ?>
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Choisir une adresse enregistrée :</h6>
                            <div class="row g-3">
                                <?php foreach ($userAddresses as $addr): ?>
                                    <div class="col-md-6">
                                        <div class="form-check card p-3 border-2 h-100">
                                            <input class="form-check-input" type="radio" name="address_id"
                                                id="addr_<?= $addr['id_adresse'] ?>" value="<?= $addr['id_adresse'] ?>"
                                                <?= $addr['par_defaut'] ? 'checked' : '' ?>>
                                            <label class="form-check-label w-100 cursor-pointer"
                                                for="addr_<?= $addr['id_adresse'] ?>">
                                                <div class="fw-bold">
                                                    <?= htmlspecialchars($addr['nom_de_contact']) ?>
                                                </div>
                                                <div class="small text-muted mb-1">
                                                    <?= htmlspecialchars($addr['tel']) ?>
                                                </div>
                                                <div class="small">
                                                    <?= htmlspecialchars($addr['ville']) ?>,
                                                    <?= htmlspecialchars($addr['pays']) ?>
                                                </div>
                                                <div class="small">
                                                    <?= htmlspecialchars($addr['code_Postal']) ?>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                <div class="col-md-6">
                                    <div
                                        class="form-check card p-3 border-2 border-dashed h-100 d-flex align-items-center justify-content-center bg-light">
                                        <input class="form-check-input" type="radio" name="address_id" id="addr_new"
                                            value="new">
                                        <label class="form-check-label w-100 text-center cursor-pointer" for="addr_new">
                                            <i class="bi bi-plus-circle fs-3 text-muted mb-2 d-block"></i>
                                            <span class="fw-bold text-muted">Nouvelle Adresse</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div id="new-address-form" class="<?= !empty($userAddresses) ? 'collapse' : '' ?>">
                        <h6 class="fw-bold mb-3">Nouvelle adresse de livraison :</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nom complet du contact</label>
                                <input type="text" name="nom_de_contact" class="form-control"
                                    placeholder="Mme/M. Nom complet">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Téléphone</label>
                                <input type="text" name="tel" class="form-control" placeholder="+212 6 XX XX XX XX">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Ville</label>
                                <input type="text" name="ville" class="form-control" placeholder="Ex: Casablanca">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Code Postal</label>
                                <input type="text" name="code_Postal" class="form-control" placeholder="XXXXX">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Pays</label>
                                <input type="text" name="pays" class="form-control" value="Maroc">
                            </div>
                        </div>
                    </div>

                    <hr class="my-5">

                    <h4 class="fw-bold mb-4"><i class="bi bi-credit-card me-2 text-eb-red"></i>Mode de Paiement</h4>
                    <div class="row g-3 mb-5">
                        <div class="col-md-4">
                            <div class="form-check card p-3 border-2 h-100">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_cod"
                                    value="cod" checked>
                                <label class="form-check-label w-100 cursor-pointer" for="pay_cod">
                                    <h6 class="fw-bold mb-2 small-title">Espèces à la livraison</h6>
                                    <p class="xsmall text-muted mb-0">Payez lors de la réception.</p>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check card p-3 border-2 h-100">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_card"
                                    value="card">
                                <label class="form-check-label w-100 cursor-pointer" for="pay_card">
                                    <h6 class="fw-bold mb-2 small-title">Carte Bancaire</h6>
                                    <p class="xsmall text-muted mb-0">Visa, Mastercard, CMI.</p>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check card p-3 border-2 h-100">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_paypal"
                                    value="paypal">
                                <label class="form-check-label w-100 cursor-pointer" for="pay_paypal">
                                    <h6 class="fw-bold mb-2 small-title">PayPal</h6>
                                    <p class="xsmall text-muted mb-0">Paiement sécurisé PayPal.</p>
                                </label>
                            </div>
                        </div>
                    </div>

                    
                    <div id="card-details" class="collapse mb-5 bg-light p-4 rounded border">
                        <h6 class="fw-bold mb-3">Informations de la carte :</h6>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small">Numéro de carte</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-credit-card"></i></span>
                                    <input type="text" name="card_number" class="form-control"
                                        placeholder="XXXX XXXX XXXX XXXX">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Date d'expiration</label>
                                <input type="text" name="card_expiry" class="form-control" placeholder="MM/YY">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">CVV</label>
                                <input type="text" name="card_cvv" class="form-control" placeholder="XXX">
                            </div>
                        </div>
                    </div>

                    
                    <div id="paypal-details" class="collapse mb-5 text-center bg-light p-4 rounded border">
                        <a href="https://www.paypal.com" target="_blank" rel="noopener noreferrer">
                            <img src="https://www.paypalobjects.com/webstatic/mktg/logo/pp_cc_mark_111x69.jpg"
                                alt="PayPal" class="mb-3">
                        </a>
                        <p class="text-muted">Vous serez redirigé vers le site sécurisé de PayPal pour finaliser votre
                            paiement.</p>
                    </div>

                    <div class="text-end">
                        <a href="index.php?controller=cart&action=index"
                            class="btn btn-outline-secondary btn-lg px-4 me-2 rounded-pill">
                            <i class="bi bi-arrow-left me-2"></i>Retour au panier
                        </a>
                        <button type="submit" class="btn btn-eb-red btn-lg px-5 rounded-pill shadow fw-bold">
                            CONFIRMER MA COMMANDE <i class="bi bi-check2-circle ms-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4 d-none d-lg-block">
        <div class="card border-0 shadow-lg sticky-top" style="top: 100px;">
            <div class="card-header bg-eb-navy text-white py-3">
                <h5 class="mb-0 fw-bold">Résumé de la commande</h5>
            </div>
            <div class="card-body p-0">
                <div class="overflow-auto" style="max-height: 400px;">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="d-flex align-items-center p-3 border-bottom">
                            <img src="<?= $item['image_url'] ?: 'https://via.placeholder.com/60' ?>"
                                alt="<?= htmlspecialchars($item['designation']) ?>" class="rounded border"
                                style="width: 60px; height: 60px; object-fit: contain;">
                            <div class="ms-3 flex-grow-1">
                                <h6 class="small fw-bold mb-0 text-truncate" style="max-width: 150px;">
                                    <?= htmlspecialchars($item['designation']) ?>
                                </h6>
                                <div class="small text-muted">Qté:
                                    <?= $item['quantite'] ?>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="small fw-bold text-eb-navy">
                                    <?= number_format($item['sous_total'], 2, ',', ' ') ?> DH
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="p-4 bg-light">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Sous-total</span>
                        <span class="fw-bold">
                            <?= number_format($total, 2, ',', ' ') ?> DH
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Livraison</span>
                        <span class="text-success fw-bold">Gratuit</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <h5 class="fw-bold mb-0 text-eb-navy">TOTAL</h5>
                        <h4 class="fw-bold mb-0 text-eb-red">
                            <?= number_format($total, 2, ',', ' ') ?> DH
                        </h4>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white p-3 border-0">
                <small class="text-muted">
                    <i class="bi bi-shield-check me-1"></i> Transaction sécurisée par Bousfiha Electro.
                </small>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // --- Address Selection Logic ---
        const addrRadios = document.querySelectorAll('input[name="address_id"]');
        const newAddrForm = document.getElementById('new-address-form');
        const addrCollapse = new bootstrap.Collapse(newAddrForm, { toggle: false });

        function toggleAddress() {
            const checkedRadio = document.querySelector('input[name="address_id"]:checked');
            if (checkedRadio && checkedRadio.value === 'new') {
                addrCollapse.show();
                newAddrForm.querySelectorAll('input').forEach(input => {
                    if (input.name !== 'par_defaut') input.required = true;
                });
            } else {
                addrCollapse.hide();
                newAddrForm.querySelectorAll('input').forEach(input => {
                    input.required = false;
                });
            }
        }

        addrRadios.forEach(radio => radio.addEventListener('change', toggleAddress));
        toggleAddress(); // Initial state

        // --- Payment Selection Logic ---
        const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
        const cardDetails = document.getElementById('card-details');
        const paypalDetails = document.getElementById('paypal-details');

        // Initialize Bootstrap collapse instances
        const cardCollapse = new bootstrap.Collapse(cardDetails, { toggle: false });
        const paypalCollapse = new bootstrap.Collapse(paypalDetails, { toggle: false });

        function togglePayment() {
            const selected = document.querySelector('input[name="payment_method"]:checked').value;

            if (selected === 'card') {
                cardCollapse.show();
                paypalCollapse.hide();
            } else if (selected === 'paypal') {
                paypalCollapse.show();
                cardCollapse.hide();
            } else {
                cardCollapse.hide();
                paypalCollapse.hide();
            }
        }

        paymentRadios.forEach(radio => radio.addEventListener('change', togglePayment));
        togglePayment(); // Initial state
    });
</script>

<style>
    .text-eb-navy {
        color: var(--eb-navy);
    }

    .text-eb-red {
        color: var(--eb-red);
    }

    .bg-eb-navy {
        background-color: var(--eb-navy);
    }

    .border-dashed {
        border-style: dashed !important;
    }

    .cursor-pointer {
        cursor: pointer;
    }

    .form-check.card {
        transition: all 0.2s ease;
    }

    .form-check-input:checked+.form-check-label {
        /* No specific style here, the card border changes via the next rule */
    }

    .form-check.card:has(.form-check-input:checked) {
        border-color: var(--eb-red) !important;
        background-color: #fff4f4;
    }

    input:required {
        border-color: #dee2e6;
    }

    input:required:invalid {
        /* border-color: #dc3545; */
    }
</style>



<?php require_once '../app/views/layout/footer.php'; ?>