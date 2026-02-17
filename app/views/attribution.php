<!-- Page Attribution — Besoins par ville vs Stock BNGRC -->
<div class="page-header">
    <div>
        <h1 class="page-title">Besoins vs Dons par Ville</h1>
        <p class="page-subtitle">Satisfaire les besoins à partir du stock BNGRC</p>
    </div>
</div>

<!-- Statistiques globales -->
<div class="stats-grid">
    <div class="stat-card stat-primary">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg>
        </div>
        <div class="stat-content">
            <span class="stat-value"><?= number_format($totalDemande, 0, ',', ' ') ?></span>
            <span class="stat-label">Total Demandé</span>
        </div>
    </div>
    <div class="stat-card stat-success">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
        </div>
        <div class="stat-content">
            <span class="stat-value"><?= number_format($totalDons, 0, ',', ' ') ?></span>
            <span class="stat-label">Total Attribué</span>
        </div>
    </div>
    <div class="stat-card stat-warn">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div class="stat-content">
            <span class="stat-value"><?= number_format($totalReste, 0, ',', ' ') ?></span>
            <span class="stat-label">Reste à Satisfaire</span>
        </div>
    </div>
</div>

<!-- Tableau de bord : Stock par catégorie + Demandes par catégorie -->
<div class="dashboard-grid">
    <!-- Stock de dons par catégorie -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                Stock de Dons par Catégorie
            </h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Catégorie</th>
                            <th>Stock Disponible</th>
                            <th>Unité</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($stockByCategory)): ?>
                            <?php foreach ($stockByCategory as $s): ?>
                                <tr>
                                    <td><span class="tag"><?= htmlspecialchars($s['nom_type']) ?></span></td>
                                    <td class="text-right font-bold"><?= number_format($s['total_stock'], 0, ',', ' ') ?></td>
                                    <td><?= htmlspecialchars($s['unites']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="text-center text-muted">Aucun stock</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Demandes par catégorie -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                Total des Demandes par Catégorie
            </h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Catégorie</th>
                            <th>Total Demandé</th>
                            <th>Unité</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($demandesByCategory)): ?>
                            <?php foreach ($demandesByCategory as $d): ?>
                                <tr>
                                    <td><span class="tag"><?= htmlspecialchars($d['nom_type']) ?></span></td>
                                    <td class="text-right font-bold"><?= number_format($d['total_demande'], 0, ',', ' ') ?></td>
                                    <td><?= htmlspecialchars($d['unites']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="text-center text-muted">Aucune demande</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Montants d'achat par ville -->
<?php if (!empty($achatsByVille)): ?>
<div class="card card-table">
    <div class="card-header">
        <h2 class="card-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/></svg>
            Montants d'Achats par Ville
        </h2>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Ville</th>
                        <th>Nombre d'Achats</th>
                        <th>Montant Total (Ar)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $grandTotalAchats = 0;
                        foreach ($achatsByVille as $av): 
                            $grandTotalAchats += $av['total_achats'];
                    ?>
                        <tr>
                            <td>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" style="display:inline; vertical-align:middle; margin-right:4px;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <?= htmlspecialchars($av['nom_ville']) ?>
                            </td>
                            <td class="text-center"><?= $av['nb_achats'] ?></td>
                            <td class="text-right font-bold"><?= number_format($av['total_achats'], 0, ',', ' ') ?> Ar</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" class="text-right font-bold" style="border-top: 2px solid var(--slate-300);">Grand Total</td>
                        <td class="text-right font-bold" style="border-top: 2px solid var(--slate-300); color: var(--primary-700);">
                            <?= number_format($grandTotalAchats, 0, ',', ' ') ?> Ar
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Besoins par ville avec attribution -->
<?php foreach ($besoinsVsDons as $ville => $items): ?>
    <div class="card card-table">
        <div class="card-header">
            <h3 class="card-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <?= htmlspecialchars($ville) ?>
            </h3>
            <span class="badge badge-info"><?= count($items) ?> ressource(s)</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Ressource</th>
                            <th>Demandé</th>
                            <th>Attribué</th>
                            <th>Reste</th>
                            <th>Stock</th>
                            <th>Progression</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $b): ?>
                            <?php
                                $pct = $b['demande'] > 0 ? round(($b['total_dons'] / $b['demande']) * 100) : 0;
                                $pct = min($pct, 100);
                                $reste = max(0, $b['reste']);
                            ?>
                            <tr class="<?= $b['statut'] === 'insuffisant' ? 'row-alert' : '' ?>">
                                <td><span class="tag"><?= htmlspecialchars($b['nom_type']) ?></span></td>
                                <td><?= htmlspecialchars($b['nom_ressource']) ?></td>
                                <td class="text-right"><?= number_format($b['demande'], 0, ',', ' ') ?> <?= htmlspecialchars($b['unites']) ?></td>
                                <td class="text-right"><?= number_format($b['total_dons'], 0, ',', ' ') ?></td>
                                <td class="text-right font-bold"><?= number_format($reste, 0, ',', ' ') ?></td>
                                <td class="text-right"><?= number_format($b['stock_disponible'], 0, ',', ' ') ?></td>
                                <td>
                                    <div class="progress-bar">
                                        <div class="progress-fill progress-<?= $b['statut'] ?>" style="width: <?= $pct ?>%"></div>
                                        <span class="progress-text"><?= $pct ?>%</span>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($b['statut'] === 'satisfait'): ?>
                                        <span class="badge badge-success">✓ Satisfait</span>
                                    <?php elseif ($b['statut'] === 'stock_suffisant'): ?>
                                        <span class="badge badge-warning">Stock OK</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">⚠ Insuffisant</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($reste > 0 && $b['stock_disponible'] > 0): ?>
                                        <form action="/attribution/attribuer" method="POST" class="attribution-form">
                                            <input type="hidden" name="id_besoin" value="<?= $b['id_besoin'] ?>">
                                            <div class="attribution-input-group">
                                                <input type="number" name="quantite" 
                                                       class="form-input form-input-sm" 
                                                       min="1" 
                                                       max="<?= min($reste, $b['stock_disponible']) ?>"
                                                       value="<?= min($reste, $b['stock_disponible']) ?>"
                                                       required>
                                                <button type="submit" class="btn btn-sm btn-success" title="Attribuer">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><polyline points="20 6 9 17 4 12"/></svg>
                                                </button>
                                            </div>
                                        </form>
                                    <?php elseif ($reste <= 0): ?>
                                        <span class="text-muted">—</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Pas de stock</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endforeach; ?>
