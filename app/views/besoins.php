<!-- Page Besoins — Formulaire + Affichage -->
<div class="page-header">
    <div>
        <h1 class="page-title">Gestion des Besoins</h1>
        <p class="page-subtitle">Enregistrement et suivi des besoins par ville et type de ressource</p>
    </div>
</div>

<!-- Formulaire d'insertion -->
<div class="card card-form">
    <div class="card-header">
        <h2 class="card-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Nouveau Besoin
        </h2>
    </div>
    <div class="card-body">
        <form action="/besoins/store" method="POST" class="form-grid" id="form-besoin">
            <div class="form-group">
                <label for="id_ville" class="form-label">Ville</label>
                <select name="id_ville" id="id_ville" class="form-select" required>
                    <option value="">— Sélectionner une ville —</option>
                    <?php foreach ($villes as $v): ?>
                        <option value="<?= $v['id_ville'] ?>"><?= htmlspecialchars($v['nom_ville']) ?> (<?= htmlspecialchars($v['nom_region']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="id_type" class="form-label">Type de Ressource</label>
                <select name="id_type" id="id_type" class="form-select" required onchange="loadRessources(this.value)">
                    <option value="">— Sélectionner un type —</option>
                    <?php foreach ($types as $t): ?>
                        <option value="<?= $t['id_type'] ?>"><?= htmlspecialchars($t['nom_type']) ?> (<?= htmlspecialchars($t['unites']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="id_ressource" class="form-label">Ressource</label>
                <select name="id_ressource" id="id_ressource" class="form-select" required>
                    <option value="">— Choisir le type d'abord —</option>
                    <?php foreach ($ressources as $r): ?>
                        <option value="<?= $r['id_ressource'] ?>" data-type="<?= $r['id_type'] ?>"><?= htmlspecialchars($r['nom_ressource']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="quantite" class="form-label">Quantité demandée</label>
                <input type="number" name="quantite" id="quantite" class="form-input" min="1" required placeholder="Ex: 5000">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                    Enregistrer le besoin
                </button>
                <button type="reset" class="btn btn-secondary">Réinitialiser</button>
            </div>
        </form>
    </div>
</div>

<!-- Filtres d'affichage -->
<div class="view-toggle">
    <button class="toggle-btn active" data-view="ville" onclick="switchView('ville', this)">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
        Par Ville
    </button>
    <button class="toggle-btn" data-view="type" onclick="switchView('type', this)">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        Par Type
    </button>
</div>

<!-- Affichage par ville -->
<div id="view-ville" class="view-section active">
    <?php if (empty($besoinsByVille)): ?>
        <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg>
            <p>Aucun besoin enregistré</p>
        </div>
    <?php else: ?>
        <?php foreach ($besoinsByVille as $ville => $items): ?>
            <div class="card card-table">
                <div class="card-header">
                    <h3 class="card-title">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <?= htmlspecialchars($ville) ?>
                    </h3>
                    <span class="badge badge-info"><?= count($items) ?> besoin(s)</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Ressource</th>
                                    <th>Demandé</th>
                                    <th>Reçu</th>
                                    <th>Reste</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $b): ?>
                                    <tr>
                                        <td><span class="tag"><?= htmlspecialchars($b['nom_type']) ?></span></td>
                                        <td><?= htmlspecialchars($b['nom_ressource']) ?></td>
                                        <td class="text-right"><?= number_format($b['demande'], 0, ',', ' ') ?> <?= htmlspecialchars($b['unites']) ?></td>
                                        <td class="text-right"><?= number_format($b['dons_cumules'], 0, ',', ' ') ?> <?= htmlspecialchars($b['unites']) ?></td>
                                        <td class="text-right font-bold"><?= number_format(max(0, $b['reste_a_satisfaire']), 0, ',', ' ') ?> <?= htmlspecialchars($b['unites']) ?></td>
                                        <td>
                                            <?php if ($b['reste_a_satisfaire'] <= 0): ?>
                                                <span class="badge badge-success">Satisfait</span>
                                            <?php elseif ($b['dons_cumules'] > 0): ?>
                                                <span class="badge badge-warning">Partiel</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger">En attente</span>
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
    <?php endif; ?>
</div>

<!-- Affichage par type -->
<div id="view-type" class="view-section">
    <?php if (empty($besoinsByType)): ?>
        <div class="empty-state">
            <p>Aucun besoin enregistré</p>
        </div>
    <?php else: ?>
        <?php foreach ($besoinsByType as $type => $items): ?>
            <div class="card card-table">
                <div class="card-header">
                    <h3 class="card-title">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                        <?= htmlspecialchars($type) ?>
                    </h3>
                    <span class="badge badge-info"><?= count($items) ?> besoin(s)</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Ville</th>
                                    <th>Ressource</th>
                                    <th>Demandé</th>
                                    <th>Reçu</th>
                                    <th>Reste</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $b): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($b['nom_ville']) ?></td>
                                        <td><?= htmlspecialchars($b['nom_ressource']) ?></td>
                                        <td class="text-right"><?= number_format($b['demande'], 0, ',', ' ') ?> <?= htmlspecialchars($b['unites']) ?></td>
                                        <td class="text-right"><?= number_format($b['dons_cumules'], 0, ',', ' ') ?> <?= htmlspecialchars($b['unites']) ?></td>
                                        <td class="text-right font-bold"><?= number_format(max(0, $b['reste_a_satisfaire']), 0, ',', ' ') ?> <?= htmlspecialchars($b['unites']) ?></td>
                                        <td>
                                            <?php if ($b['reste_a_satisfaire'] <= 0): ?>
                                                <span class="badge badge-success">Satisfait</span>
                                            <?php elseif ($b['dons_cumules'] > 0): ?>
                                                <span class="badge badge-warning">Partiel</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger">En attente</span>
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
    <?php endif; ?>
</div>
