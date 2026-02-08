<?php include '../app/views/layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Administration des Produits</h1>
    <a href="index.php?admin=1&action=create" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Ajouter un Produit
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Image</th>
                        <th>Désignation</th>
                        <th>Catégorie</th>
                        <th>Marque</th>
                        <th>Prix Vente</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">Aucun produit trouvé.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <?php if ($product['image_url']): ?>
                                        <img src="<?= $product['image_url'] ?>"
                                            alt="<?= htmlspecialchars($product['designation']) ?>"
                                            style="width: 50px; height: 50px; object-fit: cover;" class="rounded">
                                    <?php else: ?>
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                            style="width: 50px; height: 50px;">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><strong>
                                        <?= htmlspecialchars($product['designation']) ?>
                                    </strong></td>
                                <td>
                                    <?= htmlspecialchars($product['nomCategorie'] ?? 'N/A') ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($product['nomMarque'] ?? 'N/A') ?>
                                </td>
                                <td>
                                    <?= number_format($product['prixVente'], 2, ',', ' ') ?> DH
                                </td>
                                <td>
                                    <span
                                        class="badge <?= $product['quantiteStock'] <= $product['stock_critique'] ? 'bg-danger' : 'bg-success' ?>">
                                        <?= $product['quantiteStock'] ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="index.php?action=show&id=<?= $product['id_produit'] ?>"
                                            class="btn btn-outline-info" title="Voir (Public)">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="index.php?admin=1&action=edit&id=<?= $product['id_produit'] ?>"
                                            class="btn btn-outline-warning" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="index.php?admin=1&action=delete&id=<?= $product['id_produit'] ?>"
                                            class="btn btn-outline-danger" title="Supprimer"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../app/views/layout/footer.php'; ?>