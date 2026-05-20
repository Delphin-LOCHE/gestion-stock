<?php
// app/views/admin/dashboard.php
require_once __DIR__ . '/../models/Site.php';
require_once __DIR__ . '/../models/Stock.php';
require_once __DIR__ . '/../models/Lot.php';
require_once __DIR__ . '/../models/Produit.php';

$siteModel = new Site();
$stockModel = new Stock();
$lotModel = new Lot();
$produitModel = new Produit();

$sites = $siteModel->getAll();
$statsGlobal = [];
$alertesGlobal = [];

foreach($sites as $site) {
    $statsGlobal[$site['id']] = $stockModel->getStatsBySite($site['id']);
    $alertesGlobal[$site['id']] = $lotModel->getAlertesExpirationParSite($site['id']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Stock & Produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            z-index: 1000;
            overflow-y: auto;
        }
        .sidebar-header { padding: 30px 25px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header h2 { font-size: 1.5rem; background: linear-gradient(135deg, #667eea, #764ba2); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .nav-menu { list-style: none; padding: 0 15px; }
        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 18px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            border-radius: 12px;
            gap: 12px;
        }
        .nav-link:hover { background: rgba(255,255,255,0.1); color: white; }
        .nav-link.active { background: linear-gradient(135deg, #667eea, #764ba2); color: white; }
        .main-content { margin-left: 280px; padding: 25px 35px; min-height: 100vh; }
        .stat-card { background: white; border-radius: 16px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .site-card { cursor: pointer; transition: transform 0.2s; }
        .site-card:hover { transform: translateY(-5px); }
        .alert-card { background: #fff3cd; border-left: 4px solid #ff9800; margin-bottom: 10px; padding: 10px 15px; border-radius: 8px; }
        .alert-danger-card { background: #ffebee; border-left: 4px solid #f44336; }
        @media (max-width: 992px) { .sidebar { transform: translateX(-100%); } .main-content { margin-left: 0; } .menu-toggle { display: block; position: fixed; top: 20px; left: 20px; z-index: 1100; } }
        @media (min-width: 993px) { .menu-toggle { display: none; } }
    </style>
</head>
<body>

<button class="menu-toggle btn btn-primary" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-boxes fa-2x mb-2"></i>
        <h2>Stock & Produit</h2>
        <p>Admin Dashboard</p>
    </div>
    <ul class="nav-menu">
        <li class="nav-item"><a href="?action=admin_dashboard" class="nav-link active"><i class="fas fa-chart-line"></i> Dashboard Global</a></li>
        <li class="nav-item"><a href="?action=accueil" class="nav-link"><i class="fas fa-home"></i> Accueil</a></li>
        <li class="nav-item"><a href="?action=stocks" class="nav-link"><i class="fas fa-warehouse"></i> Stocks</a></li>
        <li class="nav-item"><a href="?action=produits" class="nav-link"><i class="fas fa-box"></i> Produits</a></li>
        <li class="nav-item"><a href="?action=sites" class="nav-link"><i class="fas fa-store"></i> Sites</a></li>
        <li class="nav-item"><a href="?action=logout" class="nav-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
    </ul>
</div>

<div class="main-content">
    <h1 class="mb-4"><i class="fas fa-chart-line me-2"></i> Tableau de bord Administrateur</h1>
    
    <!-- Cartes globales -->
    <div class="row mb-4">
        <div class="col-md-3"><div class="stat-card text-center"><i class="fas fa-store fa-2x text-primary"></i><h3 class="mt-2"><?= count($sites) ?></h3><p>Sites</p></div></div>
        <div class="col-md-3"><div class="stat-card text-center"><i class="fas fa-boxes fa-2x text-success"></i><h3 class="mt-2"><?= number_format(array_sum(array_column($statsGlobal, 'total_stock'))) ?></h3><p>Stock total</p></div></div>
        <div class="col-md-3"><div class="stat-card text-center"><i class="fas fa-arrow-down fa-2x text-success"></i><h3 class="mt-2">+<?= number_format(array_sum(array_column($statsGlobal, 'entrees'))) ?></h3><p>Entrées (mois)</p></div></div>
        <div class="col-md-3"><div class="stat-card text-center"><i class="fas fa-arrow-up fa-2x text-danger"></i><h3 class="mt-2">-<?= number_format(array_sum(array_column($statsGlobal, 'sorties'))) ?></h3><p>Sorties (mois)</p></div></div>
    </div>
    
    <!-- Liste des sites -->
    <h3 class="mb-3"><i class="fas fa-store me-2"></i> Vue d'ensemble des sites</h3>
    <div class="row">
        <?php foreach($sites as $site): ?>
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="stat-card site-card" onclick="window.location.href='?action=site_dashboard&id=<?= $site['id'] ?>&nom=<?= urlencode($site['nom']) ?>'">
                <div class="d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-building me-2"></i> <?= htmlspecialchars($site['nom']) ?></h4>
                    <span class="badge bg-primary"><?= htmlspecialchars($site['ville']) ?></span>
                </div>
                <hr>
                <div class="row text-center">
                    <div class="col-4"><small>Stock</small><br><strong><?= number_format($statsGlobal[$site['id']]['total_stock'] ?? 0) ?></strong></div>
                    <div class="col-4 text-success"><small>Entrées</small><br><strong>+<?= number_format($statsGlobal[$site['id']]['entrees'] ?? 0) ?></strong></div>
                    <div class="col-4 text-danger"><small>Sorties</small><br><strong>-<?= number_format($statsGlobal[$site['id']]['sorties'] ?? 0) ?></strong></div>
                </div>
                <?php if(!empty($alertesGlobal[$site['id']])): ?>
                <div class="mt-2">
                    <small class="text-warning"><i class="fas fa-exclamation-triangle"></i> <?= count($alertesGlobal[$site['id']]) ?> alerte(s)</small>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
    function toggleSidebar() { document.getElementById('sidebar').classList.toggle('active'); }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>