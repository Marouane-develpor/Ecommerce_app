<?php include '../app/views/layout/header.php'; ?>

<div class="row justify-content-center py-5">
    <div class="col-md-5">
        <div class="card border-0 shadow-lg">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <h2 class="fw-bold" style="color: var(--eb-navy);">Connexion</h2>
                    <p class="text-muted">Heureux de vous revoir !</p>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['registered'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Inscription réussie ! Vous pouvez maintenant vous connecter.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="index.php?controller=auth&action=handleLogin" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold small text-muted text-uppercase">Email</label>
                        <input type="email" name="email" id="email" class="form-control form-control-lg border-2"
                            placeholder="votre@email.com" required>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between">
                            <label for="password" class="form-label fw-bold small text-muted text-uppercase">Mot de
                                passe</label>
                            <a href="#" class="small text-decoration-none" style="color: var(--eb-red);">Oublié ?</a>
                        </div>
                        <input type="password" name="password" id="password"
                            class="form-control form-control-lg border-2" placeholder="••••••••" required>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember">
                            <label class="form-check-label small" for="remember">
                                Se souvenir de moi
                            </label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-eb-red btn-lg w-100 rounded-pill fw-bold mb-4 shadow">SE
                        CONNECTER</button>

                    <div class="text-center">
                        <p class="mb-0 text-muted">Vous n'avez pas de compte ? <a
                                href="index.php?controller=auth&action=register" class="fw-bold text-decoration-none"
                                style="color: var(--eb-navy);">S'inscrire</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../app/views/layout/footer.php'; ?>