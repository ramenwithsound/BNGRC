<?php
/**
 * Vue — Ventes de Ressources (Interface simplifiée)
 */
?>

<div class="page-container">
    <div class="page-header">
        <h1>💰 Ventes de Ressources</h1>
        <p>Vendez rapidement les ressources non demandées</p>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Collected</div>
            <div class="stat-value"><?= number_format($totalRevenu, 0, ',', ' ') ?> Ar</div>
            <div class="stat-sub"><?= $nbVentes ?> vente(s)</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Resources Available</div>
            <div class="stat-value"><?= count($ressourcesDisponibles) ?></div>
            <div class="stat-sub">ready to sell</div>
        </div>
    </div>

    <!-- Section: Effectuer une Vente -->
    <div class="card">
        <div class="card-header">
            <h2>Quick Sale</h2>
        </div>
        <div class="card-content">
            <?php if (empty($ressourcesDisponibles)): ?>
                <p style="color: #888; text-align: center; padding: 2rem;">
                    ✓ Aucune ressource non utilisée disponible pour la vente.
                </p>
            <?php else: ?>
                <div class="quick-sale-form">
                    <div style="display: grid; grid-template-columns: 2fr 1fr auto; gap: 1rem; align-items: flex-end;">
                        <div>
                            <label style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: #333;">
                                📦 Ressource à vendre
                            </label>
                            <select id="idRessource" style="width: 100%; padding: 0.75rem; border: 2px solid #134E4A; border-radius: 8px; font-size: 1rem;">
                                <option value="">-- Sélectionner --</option>
                                <?php foreach ($ressourcesDisponibles as $res): ?>
                                    <option value="<?= $res['id_ressource'] ?>" 
                                            data-prix="<?= $res['prix_unitaire'] ?>" 
                                            data-stock="<?= $res['quantite_stock'] ?>" 
                                            data-unites="<?= htmlspecialchars($res['unites']) ?>">
                                        <?= htmlspecialchars($res['nom_ressource']) ?> (Stock: <?= $res['quantite_stock'] ?> <?= htmlspecialchars($res['unites']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: #333;">
                                <span id="unitLabel">Qty</span>
                            </label>
                            <input type="number" id="quantite" min="1" placeholder="0" 
                                   style="width: 100%; padding: 0.75rem; border: 2px solid #134E4A; border-radius: 8px; font-size: 1rem;"
                                   oninput="calculerMontants()">
                        </div>

                        <button onclick="effectuerVente()" 
                                style="padding: 0.75rem 2rem; background: #27ae60; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 1rem; transition: all 0.2s;">
                            💳 VENDRE
                        </button>
                    </div>

                    <!-- Informations en temps réel -->
                    <div style="margin-top: 1.5rem; display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
                        <div style="background: #f5f5f5; padding: 1rem; border-radius: 8px; border-left: 4px solid #134E4A;">
                            <div style="font-size: 0.85rem; color: #666; margin-bottom: 0.5rem;">Prix Unitaire</div>
                            <div style="font-size: 1.25rem; font-weight: 600; color: #333;" id="prixUnitDisplay">—</div>
                        </div>
                        <div style="background: #fff3cd; padding: 1rem; border-radius: 8px; border-left: 4px solid #ffc107;">
                            <div style="font-size: 0.85rem; color: #666; margin-bottom: 0.5rem;">Commission (<?= isset($commission['pourcentage']) && is_array($commission) ? number_format($commission['pourcentage'], 1) : '10.0' ?>%)</div>
                            <div style="font-size: 1.25rem; font-weight: 600; color: #e67e22;" id="commissionDisplay">—</div>
                        </div>
                        <div style="background: #f0f9f7; padding: 1rem; border-radius: 8px; border-left: 4px solid #27ae60;">
                            <div style="font-size: 0.85rem; color: #666; margin-bottom: 0.5rem;">Montant Net</div>
                            <div style="font-size: 1.25rem; font-weight: 600; color: #27ae60;" id="montantNetDisplay">—</div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Section: Revenus par Type -->
    <?php if (!empty($revenusParType)): ?>
    <div class="card">
        <div class="card-header">
            <h2>Revenus par Catégorie</h2>
        </div>
        <div class="card-content">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Catégorie</th>
                            <th style="text-align: right;">Revenu Total</th>
                            <th style="text-align: center;">Nb Ventes</th>
                            <th style="text-align: right;">Quantité</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($revenusParType as $type): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($type['nom_type']) ?></strong></td>
                            <td style="text-align: right; color: #27ae60; font-weight: 600;">
                                <?= number_format($type['revenu_total'], 0, ',', ' ') ?> Ar
                            </td>
                            <td style="text-align: center;"><?= $type['nb_ventes'] ?></td>
                            <td style="text-align: right;"><?= $type['quantite_totale'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Section: Ventes Enregistrées -->
    <?php if (!empty($ventesEnregistrees)): ?>
    <div class="card">
        <div class="card-header">
            <h2>Historique des Ventes</h2>
        </div>
        <div class="card-content">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Ressource</th>
                            <th style="text-align: center;">Quantité</th>
                            <th style="text-align: right;">Prix Unit.</th>
                            <th style="text-align: right;">Montant Brut</th>
                            <th style="text-align: right;">Commission</th>
                            <th style="text-align: right;">Montant Net</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ventesEnregistrees as $vente): ?>
                        <tr>
                            <td>
                                <span class="badge"><?= date('d/m/Y', strtotime($vente['date_vente'])) ?></span>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($vente['nom_ressource']) ?></strong>
                                <br><small style="color: #888;"><?= htmlspecialchars($vente['nom_type']) ?></small>
                            </td>
                            <td style="text-align: center;"><?= $vente['quantite_vendue'] ?> <?= htmlspecialchars($vente['unites']) ?></td>
                            <td style="text-align: right;"><?= number_format($vente['prix_unitaire_vente'], 0, ',', ' ') ?> Ar</td>
                            <td style="text-align: right;">
                                <?php 
                                    $montantBrut = $vente['quantite_vendue'] * $vente['prix_unitaire_vente'];
                                    echo number_format($montantBrut, 0, ',', ' ') . ' Ar';
                                ?>
                            </td>
                            <td style="text-align: right; color: #e74c3c;">
                                <?php 
                                    $commission = $montantBrut - $vente['montant_total'];
                                    echo '-' . number_format($commission, 0, ',', ' ') . ' Ar';
                                ?>
                            </td>
                            <td style="text-align: right; color: #27ae60; font-weight: 600;">
                                <?= number_format($vente['montant_total'], 0, ',', ' ') ?> Ar
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>

<script>
const commissionPourcentage = <?= isset($commission['pourcentage']) && is_array($commission) ? floatval($commission['pourcentage']) : 10.00 ?>;

function calculerMontants() {
    const select = document.getElementById('idRessource');
    const quantite = parseInt(document.getElementById('quantite').value) || 0;
    const option = select.options[select.selectedIndex];
    const prixUnitaire = parseFloat(option.dataset.prix || 0);
    const unites = option.dataset.unites || '';
    
    document.getElementById('unitLabel').textContent = unites;
    
    const montantBrut = quantite * prixUnitaire;
    const montantCommission = montantBrut * (commissionPourcentage / 100);
    const montantNet = montantBrut - montantCommission;
    
    document.getElementById('prixUnitDisplay').textContent = prixUnitaire ? number_format(prixUnitaire) + ' Ar' : '—';
    document.getElementById('commissionDisplay').textContent = montantCommission ? number_format(montantCommission) + ' Ar' : '—';
    document.getElementById('montantNetDisplay').textContent = montantNet ? number_format(montantNet) + ' Ar' : '—';
}

function number_format(num) {
    return num.toLocaleString('fr-FR', {minimumFractionDigits: 0, maximumFractionDigits: 0});
}

function effectuerVente() {
    const idRessource = document.getElementById('idRessource').value;
    const quantite = document.getElementById('quantite').value;

    if (!idRessource || !quantite) {
        showFlash('error', 'Sélectionnez une ressource et une quantité');
        return;
    }

    const btn = event.target;
    btn.disabled = true;
    btn.textContent = '⏳ Traitement...';

    fetch('/ventes/store', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
            id_ressource: idRessource,
            quantite: quantite
        })
    })
    .then(r => r.json())
    .then(result => {
        if (result.success) {
            showFlash('success', result.message);
            setTimeout(() => location.reload(), 1500);
        } else {
            showFlash('error', result.message);
            btn.disabled = false;
            btn.textContent = '💳 VENDRE';
        }
    })
    .catch(err => {
        showFlash('error', 'Erreur: ' + err.message);
        btn.disabled = false;
        btn.textContent = '💳 VENDRE';
    });
}

document.getElementById('idRessource')?.addEventListener('change', calculerMontants);
document.getElementById('quantite')?.addEventListener('input', calculerMontants);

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
