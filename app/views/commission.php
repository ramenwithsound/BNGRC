<?php
/**
 * Vue — Gestion de la Commission
 */
?>

<div class="page-container">
    <div class="page-header">
        <h1>⚙️ Gestion de la Commission</h1>
        <p>Configurez le pourcentage de commission sur les ventes de ressources</p>
    </div>

    <!-- Commission Actuelle -->
    <div class="card">
        <div class="card-header">
            <h2>Commission Actuelle</h2>
        </div>
        <div class="card-content">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Pourcentage</div>
                    <div class="stat-value"><?= number_format($commission['pourcentage'], 2) ?> %</div>
                    <div class="stat-sub">appliqué à toutes les ventes</div>
                </div>
                <?php if ($commission['description']): ?>
                <div class="stat-card">
                    <div class="stat-label">Description</div>
                    <div class="stat-value" style="font-size: 1rem; line-height: 1.5;">
                        <?= htmlspecialchars($commission['description']) ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Exemple de Calcul -->
    <div class="card">
        <div class="card-header">
            <h2>Exemple de Calcul</h2>
        </div>
        <div class="card-content">
            <div style="background: #f5f5f5; padding: 1.5rem; border-radius: 8px; font-family: monospace;">
                <div style="margin-bottom: 1rem;">
                    <strong>Montant de la vente :</strong> 100 000 Ar<br>
                    <strong>Commission (<?= number_format($commission['pourcentage'], 2) ?>%) :</strong> 
                    <span style="color: #e74c3c;">-<?= number_format(100000 * $commission['pourcentage'] / 100, 0, ',', ' ') ?> Ar</span><br>
                    <strong>Montant Net :</strong> 
                    <span style="color: #27ae60; font-weight: bold;">
                        <?= number_format(100000 - (100000 * $commission['pourcentage'] / 100), 0, ',', ' ') ?> Ar
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Modifier la Commission -->
    <div class="card">
        <div class="card-header">
            <h2>Modifier la Commission</h2>
        </div>
        <div class="card-content">
            <form id="formCommission" class="form-grid">
                <div class="form-group">
                    <label for="pourcentage">Pourcentage de Commission (%) *</label>
                    <input type="number"  class="form-input" id="pourcentage" name="pourcentage" 
                           min="0" max="100" step="0.01" 
                           value="<?= $commission['pourcentage'] ?>" required>
                    <small style="color: #888;">Entre 0 et 100%</small>
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="description">Description</label>
                    <textarea id="description"  class="form-input" name="description" rows="2" placeholder="Ex: Commission standard BNGRC...">
<?= htmlspecialchars($commission['description'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="grid-column: 1 / -1;">
                    ✓ Mettre à jour la Commission
                </button>
            </form>
        </div>
    </div>

    <!-- Informations -->
    <div class="card">
        <div class="card-header">
            <h2>ℹ️ Informations</h2>
        </div>
        <div class="card-content">
            <p>
                <strong>Impact des commissions :</strong><br>
                Lorsqu'une ressource est vendue, le montant total est réduit du pourcentage de commission défini ici. 
                Cette commission s'applique à toutes les ventes, indépendamment du type de ressource.
            </p>
            <p style="margin-top: 1rem; color: #888;">
                <strong>Dernière mise à jour :</strong> <?= date('d/m/Y à H:i:s', strtotime($commission['date_mise_a_jour'])) ?>
            </p>
        </div>
    </div>

</div>

<script>
document.getElementById('formCommission')?.addEventListener('submit', async function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const data = Object.fromEntries(formData);

    try {
        const response = await fetch('/commission/update', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams(data)
        });

        const result = await response.json();

        if (result.success) {
            showFlash('success', result.message);
            setTimeout(() => location.reload(), 1500);
        } else {
            showFlash('error', result.message);
        }
    } catch (error) {
        showFlash('error', 'Erreur serveur: ' + error.message);
    }
});

function showFlash(type, message) {
    const alert = document.createElement('div');
    alert.className = `alert alert-${type}`;
    alert.innerHTML = `
        <div class="alert-content">
            ${type === 'success' ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>' : '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>'}
            <span>${message}</span>
        </div>
    `;
    document.querySelector('.main-content').insertBefore(alert, document.querySelector('.page-container'));
    setTimeout(() => alert.remove(), 4000);
}
</script>
