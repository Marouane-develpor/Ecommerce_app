<?php include '../app/views/layout/header.php'; ?>

<div class="row justify-content-center py-5">
    <div class="col-md-6">
        <div class="card border-0 shadow-lg">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <h2 class="fw-bold" style="color: var(--eb-navy);">Créer un compte</h2>
                    <p class="text-muted">Rejoignez la communauté Bousfiha Electro</p>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="index.php?controller=auth&action=handleRegister" method="POST">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="prenom"
                                class="form-label fw-bold small text-muted text-uppercase">Prénom</label>
                            <input type="text" name="prenom" id="prenom" class="form-control form-control-lg border-2"
                                placeholder="Jean" required>
                        </div>
                        <div class="col-md-6">
                            <label for="nom" class="form-label fw-bold small text-muted text-uppercase">Nom</label>
                            <input type="text" name="nom" id="nom" class="form-control form-control-lg border-2"
                                placeholder="Dupont" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold small text-muted text-uppercase">Email</label>
                        <input type="email" name="email" id="email" class="form-control form-control-lg border-2"
                            placeholder="votre@email.com" required>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label fw-bold small text-muted text-uppercase">Mot de
                            passe</label>
                        <input type="password" name="password" id="password"
                            class="form-control form-control-lg border-2" placeholder="••••••••" required>
                        <div class="form-text small">Minimum 8 caractères.</div>
                    </div>

                    <button type="submit" class="btn btn-eb-red btn-lg w-100 rounded-pill fw-bold mb-4 shadow">CRÉER MON
                        COMPTE</button>

                    <div class="text-center">
                        <p class="mb-0 text-muted">Vous avez déjà un compte ? <a
                                href="index.php?controller=auth&action=login" class="fw-bold text-decoration-none"
                                style="color: var(--eb-navy);">Se connecter</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../app/views/layout/footer.php'; ?>