<!-- Page Dons en Argent — BNGRC -->
<div class="page-header">
    <div>
        <h1 class="page-title">Dons en Argent</h1>
        <p class="page-subtitle">Enregistrement et suivi des dons financiers reçus</p>
    </div>
</div>

<!-- Statistiques financières -->
<div class="stats-grid">
    <div class="stat-card stat-primary">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
        </div>
        <div class="stat-content">
            <span class="stat-value"><?= number_format($totalRecu, 0, ',', ' ') ?></span>
            <span class="stat-label">Total Reçu (Ar)</span>
        </div>
    </div>
    <div class="stat-card stat-success">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <div class="stat-content">
            <span class="stat-value"><?= number_format($totalDispatche, 0, ',', ' ') ?></span>
            <span class="stat-label">Total Dépensé (Ar)</span>
        </div>
    </div>
    <div class="stat-card stat-warn">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/></svg>
        </div>
        <div class="stat-content">
            <span class="stat-value"><?= number_format($solde, 0, ',', ' ') ?></span>
            <span class="stat-label">Solde Disponible (Ar)</span>
        </div>
    </div>
</div>

<!-- Formulaire d'insertion -->
<div class="card card-form">
    <div class="card-header">
        <h2 class="card-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Enregistrer un Don en Argent
        </h2>
    </div>
    <div class="card-body">
        <form action="/dons-argent/store" method="POST" class="form-grid">
            <div class="form-group">
                <label for="id_ville" class="form-label">Ville bénéficiaire <small>(optionnel)</small></label>
                <select name="id_ville" id="id_ville" class="form-select">
                    <option value="">— Aucune ville spécifiée —</option>
                    <?php foreach ($villes as $v): ?>
                        <option value="<?= $v['id_ville'] ?>"><?= htmlspecialchars($v['nom_ville']) ?> (<?= htmlspecialchars($v['nom_region']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="donateur" class="form-label">Donateur <small>(optionnel)</small></label>
                <input type="text" name="donateur" id="donateur" class="form-input" placeholder="Ex: ONG Croix Rouge">
            </div>
            <div class="form-group">
                <label for="montant" class="form-label">Montant (Ar)</label>
                <input type="number" name="montant" id="montant" class="form-input" min="1" required placeholder="Ex: 5 000 000">
            </div>
            <div class="form-group">
                <label for="date_don" class="form-label">Date du don</label>
                <input type="date" name="date_don" id="date_don" class="form-input" required value="<?= date('Y-m-d') ?>">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                    Enregistrer le don
                </button>
                <button type="reset" class="btn btn-secondary">Réinitialiser</button>
            </div>
        </form>
    </div>
</div>

<!-- Liste des dons en argent par ville -->
<?php if (empty($donsByVille)): ?>
    <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
        <p>Aucun don en argent enregistré</p>
    </div>
<?php else: ?>
    <?php foreach ($donsByVille as $ville => $items): ?>
        <?php $totalVille = array_sum(array_column($items, 'montant')); ?>
        <div class="card card-table">
            <div class="card-header">
                <h3 class="card-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <?= htmlspecialchars($ville) ?>
                </h3>
                <span class="badge badge-info"><?= number_format($totalVille, 0, ',', ' ') ?> Ar — <?= count($items) ?> don(s)</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Donateur</th>
                                <th>Montant (Ar)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $d): ?>
                                <tr>
                                    <td><?= date('d/m/Y', strtotime($d['date_don'])) ?></td>
                                    <td><?= htmlspecialchars($d['donateur'] ?: '—') ?></td>
                                    <td class="text-right font-bold"><?= number_format($d['montant'], 0, ',', ' ') ?> Ar</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
