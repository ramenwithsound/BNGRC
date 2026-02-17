<?php
/**
 * Vue : Gestion des Prix des Ressources — BNGRC
 */
?>

<div class="page-container">
    <!-- Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">📊 Gestion des Prix des Ressources</h1>
            <p class="page-subtitle">Consultez, mettez à jour, créez et supprimez les ressources et leurs prix unitaires</p>
        </div>
    </div>

    <!-- Formulaire: Créer une nouvelle ressource -->
    <div class="card">
        <div class="card-header">
            <h5>➕ Ajouter une Nouvelle Ressource</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="/prix-ressource/store" class="form-grid">
                <div class="form-group">
                    <label for="nom_ressource" class="form-label">Nom de la ressource</label>
                    <input type="text" class="form-input" id="nom_ressource" name="nom_ressource" required placeholder="ex: Riz blanc, Tentes familiales">
                </div>
                <div class="form-group">
                    <label for="id_type" class="form-label">Type de ressource</label>
                    <select class="form-select" id="id_type" name="id_type" required>
                        <option value="">Sélectionner un type</option>
                        <?php foreach ($types as $type): ?>
                            <option value="<?= $type['id_type'] ?>"><?= htmlspecialchars($type['nom_type']) ?> (<?= htmlspecialchars($type['unites']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="prix" class="form-label">Prix unitaire (Ar)</label>
                    <input type="number" class="form-input" id="prix" name="prix" required step="0.01" min="0" placeholder="2500">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Ajouter Ressource</button>
                    <button type="reset" class="btn btn-secondary">Réinitialiser</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tableau: Liste des ressources -->
    <div class="card mt-4">
        <div class="card-header">
            <h5>📋 Liste des Ressources et Leurs Prix</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Ressource</th>
                        <th>Unité</th>
                        <th>Prix Unitaire (Ar)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($ressources)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Aucune ressource trouvée
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($ressources as $ressource): ?>
                            <tr>
                                <td>
                                    <span class="badge badge-type"><?= htmlspecialchars($ressource['nom_type']) ?></span>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($ressource['nom_ressource']) ?></strong>
                                </td>
                                <td>
                                    <span class="text-muted"><?= htmlspecialchars($ressource['unites']) ?></span>
                                </td>
                                <td>
                                    <form method="POST" action="/prix-ressource/update/<?= $ressource['id_ressource'] ?>" class="price-editor">
                                        <input type="number" class="price-input" name="prix" value="<?= $ressource['prix_unitaire'] ?>" step="0.01" min="0" required>
                                        <button type="submit" class="btn-icon" title="Mettre à jour">✓</button>
                                    </form>
                                </td>
                                <td>
                                    <form method="POST" action="/prix-ressource/delete/<?= $ressource['id_ressource'] ?>" class="delete-form" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette ressource ?');">
                                        <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Récapitulatif par type -->
    <div class="card mt-4">
        <div class="card-header">
            <h5>📈 Récapitulatif par Type</h5>
        </div>
        <div class="card-body">
            <div class="summary-grid">
                <?php 
                $groupedByType = [];
                foreach ($ressources as $ressource) {
                    $type = $ressource['nom_type'];
                    if (!isset($groupedByType[$type])) {
                        $groupedByType[$type] = [];
                    }
                    $groupedByType[$type][] = $ressource;
                }
                ?>
                <?php foreach ($groupedByType as $type => $items): ?>
                    <div class="summary-card">
                        <h6 class="summary-title"><?= htmlspecialchars($type) ?></h6>
                        <ul class="resource-list">
                            <?php foreach ($items as $item): ?>
                                <li>
                                    <span class="resource-name"><?= htmlspecialchars($item['nom_ressource']) ?></span>
                                    <span class="resource-price"><?= number_format($item['prix_unitaire'], 0, '.', ' ') ?> Ar/<?= htmlspecialchars($item['unites']) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<style>
    .page-container {
        padding: 2rem 0;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 2rem;
    }

    .page-title {
        font-size: 1.875rem;
        font-weight: 700;
        color: #1e3a8a;
        margin-bottom: 0.5rem;
    }

    .page-subtitle {
        color: #6b7280;
        font-size: 0.95rem;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
        align-items: flex-end;
    }

    .form-group:last-child {
        display: flex;
        gap: 0.75rem;
    }

    .form-group:last-child button {
        flex: 1;
    }

    .price-editor {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .price-input {
        width: 120px;
        padding: 0.5rem;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        font-size: 0.875rem;
        font-family: 'Inter', sans-serif;
    }

    .price-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .btn-icon {
        padding: 0.5rem 0.75rem;
        background-color: #10b981;
        color: white;
        border: none;
        border-radius: 0.375rem;
        font-size: 0.875rem;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .btn-icon:hover {
        background-color: #059669;
    }

    .delete-form {
        display: inline;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead {
        background-color: #f3f4f6;
        border-bottom: 2px solid #e5e7eb;
    }

    .table th {
        font-weight: 600;
        color: #374151;
        padding: 0.75rem 1rem;
        text-align: left;
        font-size: 0.875rem;
    }

    .table tbody tr {
        border-bottom: 1px solid #e5e7eb;
    }

    .table tbody tr:hover {
        background-color: #f9fafb;
    }

    .table td {
        padding: 0.875rem 1rem;
        vertical-align: middle;
    }

    .badge-type {
        background-color: #dbeafe;
        color: #0c4a6e;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.375rem 0.75rem;
        border-radius: 0.375rem;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
    }

    .summary-card {
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 1.25rem;
        background-color: #f9fafb;
    }

    .summary-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #3b82f6;
    }

    .resource-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .resource-list li {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px solid #e5e7eb;
        font-size: 0.875rem;
    }

    .resource-list li:last-child {
        border-bottom: none;
    }

    .resource-name {
        font-weight: 600;
        color: #111827;
    }

    .resource-price {
        color: #10b981;
        font-weight: 600;
        white-space: nowrap;
    }
</style>
