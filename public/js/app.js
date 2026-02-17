/**
 * BNGRC — Application JavaScript
 * Interactions UI, AJAX, filtres dynamiques
 */

// ==============================
// Sidebar Toggle (mobile)
// ==============================
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('open');
}

// Fermer la sidebar au clic en dehors (mobile)
document.addEventListener('click', function (e) {
    const sidebar = document.getElementById('sidebar');
    const toggle = document.querySelector('.sidebar-toggle');
    if (sidebar && sidebar.classList.contains('open') &&
        !sidebar.contains(e.target) && !toggle.contains(e.target)) {
        sidebar.classList.remove('open');
    }
});

// ==============================
// View Toggle (Par Ville / Par Type)
// ==============================
function switchView(view, btn) {
    // Masquer toutes les sections
    document.querySelectorAll('.view-section').forEach(s => s.classList.remove('active'));
    // Afficher la section sélectionnée
    const target = document.getElementById('view-' + view);
    if (target) target.classList.add('active');

    // Mettre à jour les boutons
    document.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
}

// ==============================
// Chargement dynamique des ressources par type (AJAX)
// ==============================
function loadRessources(idType) {
    const select = document.getElementById('id_ressource');
    if (!select) return;

    // Reset
    select.innerHTML = '<option value="">— Chargement... —</option>';

    if (!idType) {
        select.innerHTML = '<option value="">— Choisir le type d\'abord —</option>';
        return;
    }

    fetch('/api/ressources?id_type=' + encodeURIComponent(idType))
        .then(response => response.json())
        .then(data => {
            select.innerHTML = '<option value="">— Sélectionner une ressource —</option>';
            data.forEach(r => {
                const opt = document.createElement('option');
                opt.value = r.id_ressource;
                opt.textContent = r.nom_ressource + (r.unites ? ' (' + r.unites + ')' : '');
                select.appendChild(opt);
            });
        })
        .catch(() => {
            select.innerHTML = '<option value="">— Erreur de chargement —</option>';
        });
}

// ==============================
// Affichage info besoin (page dons)
// ==============================
function showBesoinInfo(selectEl) {
    const infoBox = document.getElementById('besoin-info');
    if (!infoBox) return;

    const option = selectEl.options[selectEl.selectedIndex];

    if (!option || !option.value) {
        infoBox.style.display = 'none';
        return;
    }

    document.getElementById('info-ville').textContent = option.dataset.ville || '—';
    document.getElementById('info-ressource').textContent = option.dataset.ressource || '—';
    document.getElementById('info-reste').textContent =
        (option.dataset.reste ? Number(option.dataset.reste).toLocaleString('fr-FR') : '—') +
        ' ' + (option.dataset.unite || '');

    // Mettre à jour le max du champ quantité
    const qtyInput = document.getElementById('quantite_don');
    if (qtyInput && option.dataset.reste) {
        qtyInput.max = option.dataset.reste;
        qtyInput.placeholder = 'Max: ' + Number(option.dataset.reste).toLocaleString('fr-FR');
    }

    infoBox.style.display = 'flex';
}

// ==============================
// Auto-dismiss des alertes flash
// ==============================
document.addEventListener('DOMContentLoaded', function () {
    const flash = document.getElementById('flash-alert');
    if (flash) {
        setTimeout(() => {
            flash.style.opacity = '0';
            flash.style.transform = 'translateY(-10px)';
            flash.style.transition = 'all 0.3s ease';
            setTimeout(() => flash.remove(), 300);
        }, 5000);
    }
});

// ==============================
// Actualisation Ajax — Page Récap
// ==============================
function refreshRecap() {
    const btn = document.getElementById('btn-refresh');
    if (!btn) return;

    // Animation du bouton
    btn.disabled = true;
    btn.innerHTML = `
        <svg class="spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
            <polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/>
            <path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/>
        </svg>
        Actualisation...
    `;

    fetch('/api/recap')
        .then(response => response.json())
        .then(data => {
            // Mettre à jour les stat-cards
            const fmt = (n) => Number(n).toLocaleString('fr-FR');

            document.getElementById('recap-besoins-total').textContent = fmt(data.besoins_total_ar);
            document.getElementById('recap-besoins-satisfaits').textContent = fmt(data.besoins_satisfaits_ar);
            document.getElementById('recap-dons-recus').textContent = fmt(data.dons_recus_ar);
            document.getElementById('recap-dons-dispatches').textContent = fmt(data.dons_dispatches_ar);

            // Mettre à jour le tableau achats par ville
            const container = document.getElementById('recap-achats-ville');
            if (container && data.achats_par_ville) {
                if (data.achats_par_ville.length === 0) {
                    container.innerHTML = `
                        <div class="empty-state">
                            <p>Aucun achat enregistré</p>
                        </div>`;
                } else {
                    let grandTotal = 0;
                    let rows = data.achats_par_ville.map(av => {
                        grandTotal += Number(av.total_achats);
                        return `<tr>
                            <td>${av.nom_ville}</td>
                            <td class="text-center">${av.nb_achats}</td>
                            <td class="text-right font-bold">${fmt(av.total_achats)} Ar</td>
                        </tr>`;
                    }).join('');

                    container.innerHTML = `
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Ville</th>
                                        <th>Nombre d'Achats</th>
                                        <th>Montant Total (Ar)</th>
                                    </tr>
                                </thead>
                                <tbody>${rows}</tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="2" class="text-right font-bold" style="border-top: 2px solid var(--slate-300);">Grand Total</td>
                                        <td class="text-right font-bold" style="border-top: 2px solid var(--slate-300); color: var(--primary-700);">${fmt(grandTotal)} Ar</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>`;
                }
            }

            // Flash de succès
            btn.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
                Actualisé !
            `;
            setTimeout(() => {
                btn.innerHTML = `
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
                        <polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/>
                        <path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/>
                    </svg>
                    Actualiser
                `;
                btn.disabled = false;
            }, 1500);
        })
        .catch(err => {
            console.error('Erreur recap:', err);
            btn.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
                    <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
                </svg>
                Erreur — Réessayer
            `;
            btn.disabled = false;
        });
}
