<!-- Page Récapitulation — BNGRC -->
<div class="page-header" style="display: flex; align-items: center; justify-content: space-between;">
    <div>
        <h1 class="page-title">Récapitulation</h1>
        <p class="page-subtitle">Vue d'ensemble en montants — besoins, dons et achats</p>
    </div>
    <button class="btn btn-primary" id="btn-refresh" onclick="refreshRecap()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
            <polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/>
            <path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/>
        </svg>
        Actualiser
    </button>
</div>

<!-- 4 Stat-cards récap -->
<div class="stats-grid" id="recap-stats">
    <div class="stat-card stat-primary">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg>
        </div>
        <div class="stat-content">
            <span class="stat-value" id="recap-besoins-total"><?= number_format($besoinsTotalAr, 0, ',', ' ') ?></span>
            <span class="stat-label">Besoins Totaux (Ar)</span>
        </div>
    </div>
    <div class="stat-card stat-success">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <div class="stat-content">
            <span class="stat-value" id="recap-besoins-satisfaits"><?= number_format($besoinsSatisfaitsAr, 0, ',', ' ') ?></span>
            <span class="stat-label">Besoins Satisfaits (Ar)</span>
        </div>
    </div>
    <div class="stat-card stat-warn">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
        </div>
        <div class="stat-content">
            <span class="stat-value" id="recap-dons-recus"><?= number_format($donsRecusAr, 0, ',', ' ') ?></span>
            <span class="stat-label">Dons Reçus (Ar)</span>
        </div>
    </div>
    <div class="stat-card stat-danger">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/></svg>
        </div>
        <div class="stat-content">
            <span class="stat-value" id="recap-dons-dispatches"><?= number_format($donsDispatchesAr, 0, ',', ' ') ?></span>
            <span class="stat-label">Dons Dispatchés (Ar)</span>
        </div>
    </div>
</div>

<!-- Barres de progression -->
<div class="dashboard-grid">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg>
                Satisfaction des Besoins
            </h2>
        </div>
        <div class="card-body">
            <?php 
                $pctBesoins = $besoinsTotalAr > 0 ? round(($besoinsSatisfaitsAr / $besoinsTotalAr) * 100) : 0;
                $pctBesoins = min($pctBesoins, 100);
            ?>
            <div class="recap-progress-label">
                <span><?= number_format($besoinsSatisfaitsAr, 0, ',', ' ') ?> Ar satisfaits</span>
                <span>sur <?= number_format($besoinsTotalAr, 0, ',', ' ') ?> Ar</span>
            </div>
            <div class="progress-bar progress-bar-lg">
                <div class="progress-fill progress-<?= $pctBesoins >= 100 ? 'satisfait' : ($pctBesoins > 50 ? 'stock_suffisant' : 'insuffisant') ?>" style="width: <?= $pctBesoins ?>%"></div>
                <span class="progress-text"><?= $pctBesoins ?>%</span>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                Utilisation des Dons
            </h2>
        </div>
        <div class="card-body">
            <?php 
                $pctDons = $donsRecusAr > 0 ? round(($donsDispatchesAr / $donsRecusAr) * 100) : 0;
                $pctDons = min($pctDons, 100);
            ?>
            <div class="recap-progress-label">
                <span><?= number_format($donsDispatchesAr, 0, ',', ' ') ?> Ar dépensés</span>
                <span>sur <?= number_format($donsRecusAr, 0, ',', ' ') ?> Ar reçus</span>
            </div>
            <div class="progress-bar progress-bar-lg">
                <div class="progress-fill progress-<?= $pctDons >= 100 ? 'satisfait' : ($pctDons > 50 ? 'stock_suffisant' : 'insuffisant') ?>" style="width: <?= $pctDons ?>%"></div>
                <span class="progress-text"><?= $pctDons ?>%</span>
            </div>
        </div>
    </div>
</div>

<!-- Achats par ville -->
<div class="card card-table">
    <div class="card-header">
        <h2 class="card-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
            Montants d'Achats par Ville
        </h2>
    </div>
    <div class="card-body" id="recap-achats-ville">
        <?php if (empty($achatsByVille)): ?>
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/></svg>
                <p>Aucun achat enregistré</p>
            </div>
        <?php else: ?>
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
                            $grandTotal = 0;
                            foreach ($achatsByVille as $av): 
                                $grandTotal += $av['total_achats'];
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
                                <?= number_format($grandTotal, 0, ',', ' ') ?> Ar
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
