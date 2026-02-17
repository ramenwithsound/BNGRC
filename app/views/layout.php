<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="BNGRC — Système de Gestion des Crises et Dons">
    <title><?= htmlspecialchars($pageTitle ?? 'BNGRC') ?> — BNGRC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <?php 
    // Récupération du solde banque pour l'afficher sur toutes les pages
    if (!isset($soldebanque)) {
        $app = \App\Config\Database::getInstance();
        $stmt = $app->query('SELECT solde FROM banque LIMIT 1');
        $row = $stmt->fetch();
        $soldebanque = $row ? (float) $row['solde'] : 0;
    }
    ?>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-brand">
            <a href="/" style="text-decoration: none; display: flex; align-items: center; gap: 1rem;">
                <div class="navbar-logo">
                    <svg viewBox="0 0 40 40" fill="none">
                        <rect width="40" height="40" rx="10" fill="#134E4A"/>
                        <path d="M12 28V12h4l4 8 4-8h4v16h-4V18l-4 8-4-8v10h-4z" fill="white"/>
                    </svg>
                </div>
                <div class="navbar-title">
                    <span class="navbar-name">BNGRC</span>
                    <span class="navbar-subtitle">Gestion des Crises & Dons</span>
                </div>
            </a>
        </div>
        <div style="display: flex; align-items: center; gap: 2rem;">
            <div style="background: #f0f9f7; padding: 0.75rem 1.5rem; border-radius: 8px; text-align: right;">
                <div style="font-size: 0.85rem; color: #666;">Solde Banque</div>
                <div style="font-size: 1.5rem; font-weight: 700; color: #27ae60;">
                    <?= number_format($soldebanque ?? 0, 0, ',', ' ') ?> Ar
                </div>
            </div>
            <button class="sidebar-toggle" onclick="toggleSidebar()" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <ul class="sidebar-nav">
                <li class="sidebar-section">Navigation</li>
                <li>
                    <a href="/attribution" class="sidebar-link <?= ($currentPage ?? '') === 'attribution' ? 'active' : '' ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z"/>
                        </svg>
                        <span>Besoins vs Dons</span>
                    </a>
                </li>
                <li>
                    <a href="/besoins" class="sidebar-link <?= ($currentPage ?? '') === 'besoins' ? 'active' : '' ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
                            <rect x="9" y="3" width="6" height="4" rx="1"/>
                            <path d="M9 14l2 2 4-4"/>
                        </svg>
                        <span>Besoins</span>
                    </a>
                </li>
                <li>
                    <a href="/dons" class="sidebar-link <?= ($currentPage ?? '') === 'dons' ? 'active' : '' ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                        </svg>
                        <span>Dons en Nature</span>
                    </a>
                </li>
                <li>
                    <a href="/dons-argent" class="sidebar-link <?= ($currentPage ?? '') === 'dons-argent' ? 'active' : '' ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
                        </svg>
                        <span>Dons en Argent</span>
                    </a>
                </li>
                <li>
                    <a href="/achats" class="sidebar-link <?= ($currentPage ?? '') === 'achats' ? 'active' : '' ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/>
                        </svg>
                        <span>Achats</span>
                    </a>
                </li>
                <li>
                    <a href="/ventes" class="sidebar-link <?= ($currentPage ?? '') === 'ventes' ? 'active' : '' ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 11-8 0"/>
                        </svg>
                        <span>Ventes</span>
                    </a>
                </li>
                <li class="sidebar-section">Synthèse</li>
                <li>
                    <a href="/recap" class="sidebar-link <?= ($currentPage ?? '') === 'recap' ? 'active' : '' ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 20V10"/><path d="M12 20V4"/><path d="M6 20v-6"/>
                        </svg>
                        <span>Récapitulation</span>
                    </a>
                </li>
                <li class="sidebar-section">Configuration</li>
                <li>
                    <a href="/prix-ressource" class="sidebar-link <?= ($currentPage ?? '') === 'prix_ressource' ? 'active' : '' ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2v20M17.5 5H9.5a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2Z"/><path d="M9 9h6M9 13h6"/>
                        </svg>
                        <span>Prix des Ressources</span>
                    </a>
                </li>
                <li>
                    <a href="/commission" class="sidebar-link <?= ($currentPage ?? '') === 'commission' ? 'active' : '' ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2a10 10 0 110 20 10 10 0 010-20z"/><path d="M12 6v12M9 9h6M9 15h6"/>
                        </svg>
                        <span>Commission</span>
                    </a>
                </li>
                <li>
                    <a href="/reinitialiser" class="sidebar-link">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        </svg>
                        <span>Reinitialiser</span>
                    </a>
                </li>
            </ul>
            <div class="sidebar-footer">
                <span>BNGRC Madagascar</span>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <?php if (!empty($_SESSION['flash'])): ?>
                <div class="alert alert-<?= $_SESSION['flash']['type'] ?>" id="flash-alert">
                    <div class="alert-content">
                        <?php if ($_SESSION['flash']['type'] === 'success'): ?>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        <?php else: ?>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                        <?php endif; ?>
                        <span><?= htmlspecialchars($_SESSION['flash']['message']) ?></span>
                    </div>
                    <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
                </div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>

            <?= $content ?? '' ?>
        </main>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="main-content">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>BNGRC</h3>
                    <p>Système de Gestion des Crises et Dons</p>
                </div>
                <div class="footer-section">
                    <h4>Liens Rapides</h4>
                    <ul>
                        <li><a href="/attribution">Besoins vs Dons</a></li>
                        <li><a href="/besoins">Besoins</a></li>
                        <li><a href="/dons">Dons</a></li>
                        <li><a href="/achats">Achats</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Ressources</h4>
                    <ul>
                        <li><a href="/">Accueil</a></li>
                        <li><a href="/recap">Récapitulatif</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <h3>ETU : 4020 - 4036 - 4138</h3>
            </div>
        </div>
    </footer>

    <script src="/js/app.js"></script>
</body>
</html>
