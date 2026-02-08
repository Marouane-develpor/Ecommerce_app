<?php include '../app/views/layout/header.php'; ?>

<div class="mb-4">
    <a href="index.php?admin=1&action=index" class="btn btn-link link-secondary p-0 mb-2">
        <i class="bi bi-arrow-left"></i> Retour à la liste admin
    </a>
    <h1>Modifier le Produit :
        <?= htmlspecialchars($product['designation']) ?>
    </h1>
</div>

<div class="card">
    <div class="card-body">
        <form action="index.php?admin=1&action=update&id=<?= $product['id_produit'] ?>" method="POST">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="designation" class="form-label">Désignation</label>
                        <input type="text" class="form-control" id="designation" name="designation"
                            value="<?= htmlspecialchars($product['designation']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="5"
                            required><?= htmlspecialchars($product['description']) ?></textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="prixAchat" class="form-label">Prix d'Achat (DH)</label>
                        <input type="number" step="0.01" class="form-control" id="prixAchat" name="prixAchat"
                            value="<?= $product['prixAchat'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="prixVente" class="form-label">Prix de Vente (DH)</label>
                        <input type="number" step="0.01" class="form-control" id="prixVente" name="prixVente"
                            value="<?= $product['prixVente'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="quantiteStock" class="form-label">Quantité en Stock</label>
                        <input type="number" class="form-control" id="quantiteStock" name="quantiteStock"
                            value="<?= $product['quantiteStock'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="stock_critique" class="form-label">Stock Critique</label>
                        <input type="number" class="form-control" id="stock_critique" name="stock_critique"
                            value="<?= $product['stock_critique'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_categorie" class="form-label">Catégorie</label>
                        <select class="form-select" id="id_categorie" name="id_categorie" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id_categorie'] ?>"
                                    <?= $product['id_categorie'] == $cat['id_categorie'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['nomCategorie']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="id_marque" class="form-label">Marque</label>
                        <select class="form-select" id="id_marque" name="id_marque" required>
                            <?php foreach ($marques as $marque): ?>
                                <option value="<?= $marque['id_marque'] ?>" <?= $product['id_marque'] == $marque['id_marque'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($marque['nomMarque']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="mt-4 text-end">
                <a href="index.php?admin=1&action=index" class="btn btn-light">Annuler</a>
                <button type="submit" class="btn btn-primary px-4">Enregistrer les modifications</button>
            </div>
        </form>
    </div>
</div>

<?php include '../app/views/layout/footer.php'; ?>