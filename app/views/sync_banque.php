<div class="container">
    <h1>🔄 Synchronisation Banque</h1>
    <p>Intégrer tous les dons existants dans la banque de l'entreprise.</p>

    <div class="card">
        <div class="card-header">
            <h2>Charger les dons vers la banque</h2>
        </div>
        <div class="card-body">
            <p style="margin-bottom: 1.5rem; color: #666;">
                Cette action va synchroniser tous les dons d'argent existants, les achats effectués et les ventes réalisées
                pour calculer le solde exact de la banque de l'entreprise.
            </p>

            <button onclick="synchroniserBanque()" class="btn btn-success" style="width: 100%; padding: 1rem;">
                💰 Synchroniser les données
            </button>

            <div id="result" style="margin-top: 2rem;"></div>
        </div>
    </div>
</div>

<script>
async function synchroniserBanque() {
    const btn = event.target;
    btn.disabled = true;
    btn.textContent = '⏳ Synchronisation en cours...';

    try {
        const response = await fetch('/sync_banque/execute', {
            method: 'POST'
        });

        const data = await response.json();
        const result = document.getElementById('result');

        if (data.success) {
            result.innerHTML = `
                <div style="background: #f0f9f7; border: 2px solid #27ae60; padding: 1.5rem; border-radius: 8px; color: #27ae60;">
                    <h3 style="margin-top: 0; color: #27ae60;">✅ ${data.message}</h3>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                        <div>
                            <strong>Total Dons:</strong><br>
                            ${data.details.dons_argent_total}
                        </div>
                        <div>
                            <strong>Total Achats:</strong><br>
                            ${data.details.achats_total}
                        </div>
                        <div>
                            <strong>Total Ventes:</strong><br>
                            ${data.details.ventes_total}
                        </div>
                        <div style="background: white; padding: 0.75rem; border-radius: 4px;">
                            <strong style="color: #134e4a;">Solde Banque:</strong><br>
                            <span style="font-size: 1.25rem; color: #27ae60; font-weight: 700;">
                                ${data.details.solde_banque}
                            </span>
                        </div>
                    </div>
                </div>
            `;
        } else {
            result.innerHTML = `
                <div style="background: #fff3cd; border: 2px solid #fe7e14; padding: 1rem; border-radius: 8px; color: #856404;">
                    ❌ Erreur: ${data.message}
                </div>
            `;
        }
    } catch (error) {
        document.getElementById('result').innerHTML = `
            <div style="background: #f8d7da; border: 2px solid #f5c6cb; padding: 1rem; border-radius: 8px; color: #721c24;">
                ❌ Erreur: ${error.message}
            </div>
        `;
    }

    btn.disabled = false;
    btn.textContent = '💰 Synchroniser les données';
}
</script>
