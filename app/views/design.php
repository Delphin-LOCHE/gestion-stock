<?php
// app/views/layout.php - Version avec gestion multi-utilisateurs (design inchangé)
require_once __DIR__ . '/../models/Site.php';
require_once __DIR__ . '/../models/User.php';

// Récupérer l'utilisateur connecté
$currentUser = $_SESSION['user'] ?? null;

// Déterminer le style selon le rôle
$isSimpleUser = ($currentUser['role'] ?? '') == 'user';

// Fonction de vérification des permissions
function hasPermission($permission) {
    if(!isset($_SESSION['user'])) return false;
    if($_SESSION['user']['role'] == 'super_admin') return true;
    $permissions = $_SESSION['user']['permissions'] ?? [];
    return isset($permissions[$permission]) && $permissions[$permission] === true;
}

$showStocks = hasPermission('stocks');
$showProduits = hasPermission('produits');
$showSites = hasPermission('sites');
$showUsers = ($_SESSION['user']['role'] ?? '') == 'super_admin';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Stock & Produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f0f2f5; overflow: hidden; height: 100vh; }
        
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
            overflow-x: hidden;
            box-shadow: 2px 0 20px rgba(0,0,0,0.1);
        }
        .sidebar-header { padding: 30px 25px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 20px; }
        .sidebar-header h2 { font-size: 1.6rem; font-weight: 700; background: linear-gradient(135deg, #667eea, #764ba2); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .sidebar-header p { font-size: 0.75rem; opacity: 0.6; }
        
        .nav-menu { list-style: none; padding: 0 15px; }
        .nav-item { margin-bottom: 8px; }
        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 18px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            gap: 12px;
            font-weight: 500;
            cursor: pointer;
        }
        .nav-link i { width: 24px; font-size: 1.2rem; }
        .nav-link:hover { background: rgba(255,255,255,0.1); color: white; transform: translateX(5px); }
        .nav-link.active { background: linear-gradient(135deg, #667eea, #764ba2); color: white; box-shadow: 0 5px 15px rgba(102,126,234,0.3); }
        
        .main-content { margin-left: 280px; height: 100vh; overflow-y: auto; overflow-x: hidden; }
        .main-content::-webkit-scrollbar { width: 8px; }
        .main-content::-webkit-scrollbar-track { background: #e0e0e0; border-radius: 10px; }
        .main-content::-webkit-scrollbar-thumb { background: #667eea; border-radius: 10px; }
        .content-container { padding: 25px 35px; min-height: 100%; }
        
        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 15px 25px;
            border-radius: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
        }
        .page-title h1 { font-size: 1.6rem; font-weight: 700; color: #1a1a2e; margin: 0; }
        .page-title p { color: #666; margin: 5px 0 0; font-size: 0.8rem; }
        .user-avatar { width: 40px; height: 40px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1rem; }
        
        .user-info-dropdown { display: flex; align-items: center; gap: 15px; cursor: pointer; }
        .user-info-dropdown .dropdown-toggle::after { display: none; }
        .user-role-badge { background: rgba(102,126,234,0.2); padding: 2px 8px; border-radius: 20px; font-size: 0.65rem; color: #667eea; display: inline-block; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 25px; }
        .stat-card { background: white; border-radius: 16px; padding: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .stat-card h4 { font-size: 0.7rem; color: #888; margin-bottom: 5px; text-transform: uppercase; }
        .stat-value { font-size: 1.6rem; font-weight: 800; color: #1a1a2e; }
        .stat-card small { font-size: 0.65rem; color: #999; }
        .stat-icon { width: 40px; height: 40px; background: rgba(102,126,234,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; }
        .stat-icon i { font-size: 1.3rem; color: #667eea; }
        
        .card-modern { background: white; border-radius: 16px; padding: 20px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .card-header-modern { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding-bottom: 12px; border-bottom: 1px solid #f0f0f0; flex-wrap: wrap; gap: 10px; }
        .card-header-modern h3 { font-size: 1.1rem; font-weight: 600; margin: 0; display: flex; align-items: center; gap: 8px; }
        
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        .form-group label { font-weight: 500; color: #333; margin-bottom: 5px; display: block; font-size: 0.8rem; }
        .form-control-custom { width: 100%; padding: 8px 12px; border: 1.5px solid #e0e0e0; border-radius: 8px; font-size: 0.85rem; }
        .form-control-custom:focus { outline: none; border-color: #667eea; }
        
        .search-filters-bar {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .search-filters-bar input {
            flex: 2;
            padding: 8px 12px;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            font-size: 0.85rem;
            min-width: 150px;
        }
        .search-filters-bar input:focus { outline: none; border-color: #667eea; }
        .search-filters-bar select {
            padding: 8px 12px;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            background: white;
            font-size: 0.85rem;
            cursor: pointer;
        }
        .search-filters-bar button {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.8rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        .search-filters-bar button:hover { transform: translateY(-1px); opacity: 0.9; }
        
        .btn-primary-custom { background: linear-gradient(135deg, #667eea, #764ba2); color: white; border: none; padding: 8px 20px; border-radius: 8px; font-size: 0.85rem; cursor: pointer; }
        .btn-danger-custom { background: #f44336; color: white; border: none; padding: 5px 10px; border-radius: 6px; font-size: 0.75rem; cursor: pointer; }
        .btn-warning-custom { background: #ff9800; color: white; border: none; padding: 5px 10px; border-radius: 6px; font-size: 0.75rem; cursor: pointer; }
        .btn-success-custom { background: #4caf50; color: white; border: none; padding: 5px 10px; border-radius: 6px; font-size: 0.75rem; cursor: pointer; }
        .btn-info-custom { background: #2196f3; color: white; border: none; padding: 6px 12px; border-radius: 6px; font-size: 0.75rem; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-secondary-custom { background: #6c757d; color: white; border: none; padding: 8px 16px; border-radius: 8px; font-size: 0.8rem; cursor: pointer; text-decoration: none; display: inline-block; }
        
        .table-container { overflow-x: auto; border-radius: 12px; }
        .table-modern { width: 100%; border-collapse: collapse; font-size: 0.8rem; }
        .table-modern thead { background: linear-gradient(135deg, #667eea, #764ba2); color: white; }
        .table-modern th { padding: 10px 12px; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; }
        .table-modern td { padding: 10px 12px; border-bottom: 1px solid #eee; }
        .table-modern tbody tr:hover { background: #f8f9fa; }
        
        .badge-entree { background: #4caf50; color: white; padding: 3px 10px; border-radius: 20px; font-size: 0.65rem; display: inline-block; }
        .badge-sortie { background: #f44336; color: white; padding: 3px 10px; border-radius: 20px; font-size: 0.65rem; display: inline-block; }
        .badge-expiration { background: #ff9800; color: white; padding: 3px 10px; border-radius: 20px; font-size: 0.65rem; display: inline-block; }
        .badge-expired { background: #f44336; color: white; padding: 3px 10px; border-radius: 20px; font-size: 0.65rem; display: inline-block; }
        
        .alertes-container { display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 20px; }
        .alert-item-stock { background: #fff3cd; border-left: 4px solid #ff9800; padding: 12px 18px; border-radius: 12px; display: flex; align-items: center; gap: 12px; flex: 1; min-width: 250px; }
        .alert-item-expiration { background: #ffebee; border-left: 4px solid #f44336; padding: 12px 18px; border-radius: 12px; display: flex; align-items: center; gap: 12px; flex: 1; min-width: 250px; }
        
        .modal-edit { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; justify-content: center; align-items: center; }
        .modal-content { background: white; border-radius: 20px; width: 90%; max-width: 500px; padding: 30px; max-height: 90vh; overflow-y: auto; }
        
        .filter-buttons { display: flex; gap: 10px; flex-wrap: wrap; }
        .filter-btn { padding: 8px 20px; border-radius: 10px; text-decoration: none; color: white; font-weight: 500; display: inline-block; }
        
        .welcome-card { background: linear-gradient(135deg, #667eea, #764ba2); color: white; border-radius: 20px; padding: 40px; text-align: center; margin-bottom: 30px; }
        .feature-card { text-align: center; padding: 30px; transition: all 0.3s; cursor: pointer; }
        .feature-card:hover { transform: translateY(-10px); }
        .feature-icon { width: 80px; height: 80px; background: rgba(102,126,234,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .feature-icon i { font-size: 2.5rem; color: #667eea; }
        
        .actions-cell { display: flex; gap: 5px; flex-wrap: wrap; }
        
        .stock-filters { display: flex; gap: 10px; margin-bottom: 15px; flex-wrap: wrap; }
        .stock-filter-btn { padding: 5px 15px; border-radius: 20px; border: none; cursor: pointer; font-weight: 500; font-size: 0.75rem; transition: all 0.2s; }
        .stock-filter-btn.active { background: linear-gradient(135deg, #667eea, #764ba2); color: white; }
        .stock-filter-btn:not(.active) { background: #e0e0e0; color: #333; }
        
        .site-selector-dropdown { margin-right: 15px; }
        .site-selector-dropdown .dropdown-toggle { background: white; border: 1px solid #e0e0e0; color: #333; border-radius: 30px; padding: 8px 20px; }
        .site-selector-dropdown .dropdown-toggle:hover { background: #f8f9fa; }
        
        /* Style pour l'impression */
        @media print {
            .sidebar, .menu-toggle, .top-header, .btn, .btn-info-custom, .btn-primary-custom, .stock-filters, .filter-buttons, .site-selector-dropdown, .user-avatar, .dropdown, .action-buttons, .user-info-dropdown {
                display: none !important;
            }
            .main-content { margin-left: 0 !important; padding: 0 !important; }
            .card-modern { box-shadow: none; border: 1px solid #ddd; page-break-inside: avoid; }
            body { background: white; }
            .table-modern th { background: #667eea !important; color: white !important; }
        }
        
        @media (max-width: 992px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .sidebar { transform: translateX(-100%); transition: transform 0.3s ease; }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .menu-toggle { display: block; position: fixed; top: 20px; left: 20px; z-index: 1100; background: #667eea; color: white; border: none; padding: 10px; border-radius: 10px; cursor: pointer; }
        }
        @media (min-width: 993px) { .menu-toggle { display: none; } }
    </style>
</head>
<body>

<button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i> Menu</button>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-boxes fa-2x mb-2"></i>
        <h2>Gestion de Stock<br>& Produit</h2>
        <p>Solution professionnelle</p>
        <div class="mt-3"><span style="font-size: 0.8rem; opacity: 0.7;"><i class="fas fa-user"></i> <?= htmlspecialchars($currentUser['username'] ?? 'Administrateur') ?></span></div>
    </div>
    <ul class="nav-menu">
        <li class="nav-item"><a href="?action=accueil" class="nav-link <?= ($activeTab ?? '') == 'accueil' ? 'active' : '' ?>"><i class="fas fa-home"></i> Accueil</a></li>
        <?php if($showStocks): ?>
        <li class="nav-item"><a href="?action=stocks" class="nav-link <?= ($activeTab ?? '') == 'stocks' ? 'active' : '' ?>"><i class="fas fa-warehouse"></i> Gestion des stocks</a></li>
        <?php endif; ?>
        <?php if($showProduits): ?>
        <li class="nav-item"><a href="?action=produits" class="nav-link <?= ($activeTab ?? '') == 'produits' ? 'active' : '' ?>"><i class="fas fa-box"></i> Gestion des produits</a></li>
        <?php endif; ?>
        <li class="nav-item"><a href="?action=journal" class="nav-link <?= ($activeTab ?? '') == 'journal' ? 'active' : '' ?>"><i class="fas fa-history"></i> Journal complet</a></li>
        <?php if($showSites): ?>
        <li class="nav-item"><a href="?action=sites" class="nav-link <?= ($activeTab ?? '') == 'sites' ? 'active' : '' ?>"><i class="fas fa-store"></i> Sites</a></li>
        <?php endif; ?>
        <?php if($showUsers): ?>
        <li class="nav-item"><a href="?action=users" class="nav-link <?= ($activeTab ?? '') == 'users' ? 'active' : '' ?>"><i class="fas fa-users"></i> Utilisateurs</a></li>
        <?php endif; ?>
        <li class="nav-item"><a href="?action=logout" class="nav-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="content-container">
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show" role="alert" style="border-radius: 15px;">
                <i class="fas <?= $_SESSION['message_type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle' ?> me-2"></i>
                <?= htmlspecialchars($_SESSION['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
        <?php endif; ?>

        <!-- ========== ACCUEIL ========== -->
        <?php if (($activeTab ?? '') == 'accueil'): ?>
        <div class="top-header">
            <div class="page-title"><h1><i class="fas fa-tachometer-alt me-2"></i>Tableau de bord</h1><p><i class="fas fa-calendar-alt"></i> <?= date('l d F Y', strtotime('now')) ?></p></div>
            <div class="d-flex align-items-center">
                <div class="dropdown site-selector-dropdown">
                    <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-store"></i> <?= $_SESSION['current_site_nom'] ?? 'Sélectionner un site' ?>
                    </button>
                    <ul class="dropdown-menu">
                        <?php
                        $siteModel = new Site();
                        $sitesList = $siteModel->getSitesActifs();
                        foreach($sitesList as $site): ?>
                        <li>
                            <form method="POST" action="?action=site-select" style="margin:0">
                                <input type="hidden" name="site_id" value="<?= $site['id'] ?>">
                                <input type="hidden" name="site_nom" value="<?= htmlspecialchars($site['nom']) ?>">
                                <button type="submit" class="dropdown-item <?= (($_SESSION['current_site_id'] ?? 0) == $site['id']) ? 'active' : '' ?>">
                                    <i class="fas fa-building"></i> <?= htmlspecialchars($site['nom']) ?> (<?= htmlspecialchars($site['ville']) ?>)
                                </button>
                            </form>
                        </li>
                        <?php endforeach; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a href="?action=sites" class="dropdown-item"><i class="fas fa-plus-circle"></i> Gérer les sites</a></li>
                    </ul>
                </div>
                <div class="user-info-dropdown dropdown">
                    <div class="d-flex align-items-center gap-2" data-bs-toggle="dropdown" style="cursor:pointer">
                        <div class="user-avatar"><i class="fas fa-user"></i></div>
                        <div class="text-end">
                            <div class="fw-bold small"><?= htmlspecialchars($currentUser['username'] ?? 'Admin') ?></div>
                            <div class="user-role-badge"><?= ucfirst($currentUser['role'] ?? 'admin') ?></div>
                        </div>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text"><i class="fas fa-envelope"></i> <?= htmlspecialchars($currentUser['email'] ?? 'admin@stock.com') ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a href="?action=logout" class="dropdown-item text-danger"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <?php if(isset($_SESSION['current_site_id'])): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle me-2"></i> Vous travaillez actuellement sur : <strong><?= $_SESSION['current_site_nom'] ?></strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-cubes"></i></div><h4>Articles en Stock</h4><div class="stat-value"><?= number_format($totalStock ?? 0) ?></div><small>Unités totales</small></div>
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-arrow-down"></i></div><h4>Entrées (mois)</h4><div class="stat-value" style="color: #4caf50;">+<?= number_format($totalEntrees ?? 0) ?></div><small>Ce mois</small></div>
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-arrow-up"></i></div><h4>Sorties (mois)</h4><div class="stat-value" style="color: #f44336;">-<?= number_format($totalSorties ?? 0) ?></div><small>Ce mois</small></div>
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-box"></i></div><h4>Produits actifs</h4><div class="stat-value"><?= number_format($totalProduits ?? 0) ?></div><small>En catalogue</small></div>
        </div>
        
        <?php if (!empty($alertes)): ?>
        <div class="card-modern">
            <div class="card-header-modern"><h3><i class="fas fa-exclamation-triangle" style="color: #ff9800;"></i> Alertes stock critique</h3></div>
            <div class="alertes-container">
                <?php foreach($alertes as $alerte): ?>
                    <div class="alert-item-stock"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($alerte) ?></div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        <?php endif; ?>

        <!-- ========== STOCKS ========== -->
        <?php if (($activeTab ?? '') == 'stocks'): ?>
        <div class="top-header">
            <div class="page-title"><h1><i class="fas fa-warehouse me-2"></i>Gestion des stocks</h1><p><i class="fas fa-calendar-alt"></i> <?= date('l d F Y', strtotime('now')) ?></p></div>
            <div class="d-flex align-items-center">
                <div class="dropdown site-selector-dropdown">
                    <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-store"></i> <?= $_SESSION['current_site_nom'] ?? 'Sélectionner un site' ?>
                    </button>
                    <ul class="dropdown-menu">
                        <?php
                        $siteModel = new Site();
                        $sitesList = $siteModel->getSitesActifs();
                        foreach($sitesList as $site): ?>
                        <li>
                            <form method="POST" action="?action=site-select" style="margin:0">
                                <input type="hidden" name="site_id" value="<?= $site['id'] ?>">
                                <input type="hidden" name="site_nom" value="<?= htmlspecialchars($site['nom']) ?>">
                                <button type="submit" class="dropdown-item <?= (($_SESSION['current_site_id'] ?? 0) == $site['id']) ? 'active' : '' ?>">
                                    <i class="fas fa-building"></i> <?= htmlspecialchars($site['nom']) ?> (<?= htmlspecialchars($site['ville']) ?>)
                                </button>
                            </form>
                        </li>
                        <?php endforeach; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a href="?action=sites" class="dropdown-item"><i class="fas fa-plus-circle"></i> Gérer les sites</a></li>
                    </ul>
                </div>
                <div class="btn-group me-2">
                    <button onclick="printStocksSection()" class="btn-info-custom" style="background: #2196f3; margin-right: 5px;"><i class="fas fa-print"></i> Imprimer</button>
                    <button onclick="window.location.href='?action=export-mouvements'" class="btn-info-custom" style="background: #4caf50;"><i class="fas fa-download"></i> Exporter CSV</button>
                </div>
                <div class="user-info-dropdown dropdown">
                    <div class="d-flex align-items-center gap-2" data-bs-toggle="dropdown" style="cursor:pointer">
                        <div class="user-avatar"><i class="fas fa-user"></i></div>
                        <div class="text-end">
                            <div class="fw-bold small"><?= htmlspecialchars($currentUser['username'] ?? 'Admin') ?></div>
                            <div class="user-role-badge"><?= ucfirst($currentUser['role'] ?? 'admin') ?></div>
                        </div>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text"><i class="fas fa-envelope"></i> <?= htmlspecialchars($currentUser['email'] ?? 'admin@stock.com') ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a href="?action=logout" class="dropdown-item text-danger"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card"><h4>Articles en Stock</h4><div class="stat-value"><?= number_format($totalStock ?? 0) ?></div></div>
            <div class="stat-card"><h4>Entrées (mois)</h4><div class="stat-value" style="color: #4caf50;">+<?= number_format($totalEntrees ?? 0) ?></div></div>
            <div class="stat-card"><h4>Sorties (mois)</h4><div class="stat-value" style="color: #f44336;">-<?= number_format($totalSorties ?? 0) ?></div></div>
            <div class="stat-card"><h4>Produits actifs</h4><div class="stat-value"><?= number_format($totalProduits ?? 0) ?></div></div>
        </div>

        <?php if (!empty($alertes)): ?>
        <div class="card-modern">
            <div class="card-header-modern"><h3><i class="fas fa-exclamation-triangle" style="color: #ff9800;"></i> Alertes</h3></div>
            <?php foreach($alertes as $alerte): ?>
                <div class="alert-item-stock"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($alerte) ?></div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="card-modern">
            <div class="card-header-modern"><h3><i class="fas fa-exchange-alt"></i> Enregistrer un mouvement</h3></div>
            <form method="POST" action="?action=stocks" id="stockForm">
                <div class="form-grid">
                    <div class="form-group"><label>Produit *</label><select name="produit_id" id="produit_id" class="form-control-custom" required><option value="">-- Sélectionnez --</option><?php foreach($produits as $produit): ?><option value="<?= $produit['id'] ?>" data-stock="<?= $produit['quantite'] ?>"><?= htmlspecialchars($produit['nom']) ?> (Stock: <?= $produit['quantite'] ?>)</option><?php endforeach; ?></select></div>
                    <div class="form-group"><label>Type *</label><select name="type" id="type" class="form-control-custom" required><option value="entree">📥 Entrée</option><option value="sortie">📤 Sortie</option></select></div>
                    <div class="form-group"><label>Quantité *</label><input type="number" name="quantite" id="quantite" class="form-control-custom" required min="1"><small id="stockInfo" class="text-muted"></small></div>
                    <div class="form-group"><label>Motif</label><input type="text" name="motif" class="form-control-custom" placeholder="Raison du mouvement"></div>
                    <div class="form-group"><label>Date</label><input type="date" name="date" class="form-control-custom" value="<?= date('Y-m-d') ?>"></div>
                </div>
                <div id="warningMessage" style="display: none; margin: 15px 0; padding: 12px; background: #fff3cd; border-radius: 12px;"><i class="fas fa-exclamation-triangle"></i> <span id="warningText"></span></div>
                <div style="text-align: right; margin-top: 20px;"><button type="reset" class="btn-secondary-custom" style="background: #6c757d; margin-right: 10px;">Réinitialiser</button><button type="submit" name="enregistrer_mouvement" class="btn-primary-custom"><i class="fas fa-save"></i> Enregistrer</button></div>
            </form>
        </div>

        <div class="stock-filters">
            <button class="stock-filter-btn active" id="filterAllMvt" onclick="filterStockMouvements('all')">📋 Tous</button>
            <button class="stock-filter-btn" id="filterEntreeMvt" onclick="filterStockMouvements('entree')">📥 Entrées</button>
            <button class="stock-filter-btn" id="filterSortieMvt" onclick="filterStockMouvements('sortie')">📤 Sorties</button>
        </div>

        <div class="card-modern">
            <div class="card-header-modern">
                <h3><i class="fas fa-history"></i> Derniers mouvements</h3>
                <div>
                    <button onclick="printSection('printArea')" class="btn-info-custom"><i class="fas fa-print"></i> Imprimer</button>
                    <button onclick="window.location.href='?action=export-mouvements'" class="btn-info-custom" style="background: #4caf50;"><i class="fas fa-download"></i> Exporter</button>
                </div>
            </div>
            <div class="table-container" id="printArea">
                <table class="table-modern">
                    <thead><tr><th>Date</th><th>Produit</th><th>Catégorie</th><th>Type</th><th>Quantité</th><th>Stock Avant</th><th>Stock Après</th><th>Motif</th></tr></thead>
                    <tbody id="stockMouvementsBody">
                        <?php foreach(array_slice($journal, 0, 50) as $j): ?>
                        <tr data-type="<?= $j['type'] ?>">
                            <td><?= date('d/m/Y H:i', strtotime($j['date_operation'])) ?></tr>
                            <td><strong><?= htmlspecialchars($j['produit_nom']) ?></strong></td>
                            <td><span class="badge" style="background: #e0e0e0;"><?= $j['categorie'] ?></span></td>
                            <td><span class="<?= $j['type'] == 'entree' ? 'badge-entree' : 'badge-sortie' ?>"><?= $j['type'] == 'entree' ? 'Entrée' : 'Sortie' ?></span></td>
                            <td class="<?= $j['type'] == 'entree' ? 'text-success' : 'text-danger' ?>"><strong><?= $j['quantite'] ?></strong></td>
                            <td><?= $j['quantite_avant'] ?></td>
                            <td><?= $j['quantite_apres'] ?></td>
                            <td><small><?= htmlspecialchars($j['motif'] ?? '-') ?></small></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- ========== PRODUITS ========== -->
        <?php if (($activeTab ?? '') == 'produits'): ?>
        <div class="top-header">
            <div class="page-title"><h1><i class="fas fa-box me-2"></i>Gestion des produits</h1><p><i class="fas fa-calendar-alt"></i> <?= date('l d F Y', strtotime('now')) ?></p></div>
            <div class="d-flex align-items-center">
                <div class="dropdown site-selector-dropdown">
                    <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-store"></i> <?= $_SESSION['current_site_nom'] ?? 'Sélectionner un site' ?>
                    </button>
                    <ul class="dropdown-menu">
                        <?php
                        $siteModel = new Site();
                        $sitesList = $siteModel->getSitesActifs();
                        foreach($sitesList as $site): ?>
                        <li>
                            <form method="POST" action="?action=site-select" style="margin:0">
                                <input type="hidden" name="site_id" value="<?= $site['id'] ?>">
                                <input type="hidden" name="site_nom" value="<?= htmlspecialchars($site['nom']) ?>">
                                <button type="submit" class="dropdown-item <?= (($_SESSION['current_site_id'] ?? 0) == $site['id']) ? 'active' : '' ?>">
                                    <i class="fas fa-building"></i> <?= htmlspecialchars($site['nom']) ?> (<?= htmlspecialchars($site['ville']) ?>)
                                </button>
                            </form>
                        </li>
                        <?php endforeach; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a href="?action=sites" class="dropdown-item"><i class="fas fa-plus-circle"></i> Gérer les sites</a></li>
                    </ul>
                </div>
                <div class="user-info-dropdown dropdown">
                    <div class="d-flex align-items-center gap-2" data-bs-toggle="dropdown" style="cursor:pointer">
                        <div class="user-avatar"><i class="fas fa-user"></i></div>
                        <div class="text-end">
                            <div class="fw-bold small"><?= htmlspecialchars($currentUser['username'] ?? 'Admin') ?></div>
                            <div class="user-role-badge"><?= ucfirst($currentUser['role'] ?? 'admin') ?></div>
                        </div>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text"><i class="fas fa-envelope"></i> <?= htmlspecialchars($currentUser['email'] ?? 'admin@stock.com') ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a href="?action=logout" class="dropdown-item text-danger"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="card-modern">
            <div class="card-header-modern"><h3><i class="fas fa-plus-circle" style="color:#4caf50;"></i> Ajouter un produit</h3></div>
            <form method="POST" action="?action=produits" id="addProductForm" onsubmit="return validateExpirationDate()">
                <div class="form-grid">
                    <div class="form-group"><label>Nom </label><input type="text" name="nom" class="form-control-custom" required></div>
                    <div class="form-group"><label>Catégorie</label><select name="categorie" class="form-control-custom"><option value="Alimentaire">Alimentaire</option><option value="Pharmaceutique">Pharmaceutique</option><option value="Électronique">Électronique</option><option value="Vêtements">Vêtements</option><option value="Autre">Autre</option></select></div>
                    <div class="form-group"><label>Description</label><input type="text" name="description" class="form-control-custom"></div>
                    <div class="form-group"><label>Prix</label><input type="number" step="0.01" name="prix" class="form-control-custom"></div>
                    <div class="form-group"><label>Quantité</label><input type="number" name="quantite" class="form-control-custom" value="0" min="0"></div>
                    <div class="form-group"><label>Stock minimum</label><input type="number" name="stock_minimum" class="form-control-custom" value="5"></div>
                    <div class="form-group"><label><input type="checkbox" name="est_perissable" id="est_perissable" value="1" onchange="toggleDateExpiration()"> Périssable</label></div>
                    <div class="form-group" id="date_expiration_group" style="display:none;"><label>Date expiration</label><input type="date" name="date_expiration" id="date_expiration" class="form-control-custom"></div>
                </div>
                <div style="text-align:right; margin-top:20px;"><button type="submit" name="ajouter_produit" class="btn-primary-custom"><i class="fas fa-save"></i> Ajouter</button></div>
            </form>
        </div>

        <div class="card-modern">
            <div class="card-header-modern"><h3><i class="fas fa-list"></i> Liste des produits</h3><span class="badge" style="background:#667eea; color:white; padding:5px 12px; border-radius:20px;"><span id="produitCount"><?= count($produits) ?></span> produit(s)</span></div>
            
            <div class="search-filters-bar">
                <i class="fas fa-search" style="color:#667eea;"></i>
                <input type="text" id="searchInput" placeholder="Rechercher un produit..." onkeyup="filterAndSortProduits()">
                <select id="categorieFilter" onchange="filterAndSortProduits()"><option value="all">Toutes catégories</option><option value="Alimentaire">Alimentaire</option><option value="Pharmaceutique">Pharmaceutique</option><option value="Électronique">Électronique</option><option value="Vêtements">Vêtements</option><option value="Autre">Autre</option></select>
                <select id="expirationFilter" onchange="filterAndSortProduits()"><option value="all">Tous</option><option value="expired">Expirés</option><option value="expiring">Expire bientôt</option><option value="non_perishable">Non périssables</option></select>
                <select id="sortSelect" onchange="filterAndSortProduits()"><option value="name_asc">Nom (A-Z)</option><option value="name_desc">Nom (Z-A)</option><option value="stock_asc">Stock croissant</option><option value="stock_desc">Stock décroissant</option><option value="price_asc">Prix croissant</option><option value="price_desc">Prix décroissant</option></select>
                <button onclick="resetAllFilters()"><i class="fas fa-undo-alt"></i> Réinitialiser</button>
            </div>
            
            <div class="table-container">
                <table class="table-modern"><thead><tr><th>ID</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Seuil</th><th>Expiration</th><th>Actions</th></tr></thead>
                    <tbody id="produitsTableBody">
                        <?php foreach($produits as $produit): 
                            $estExpire = false; $estExpirationProche = false;
                            if($produit['est_perissable'] && $produit['date_expiration']) {
                                $aujourdhui = new DateTime(); $expiration = new DateTime($produit['date_expiration']);
                                if($expiration < $aujourdhui) $estExpire = true;
                                elseif($aujourdhui->diff($expiration)->days <= 7) $estExpirationProche = true;
                            }
                        ?>
                        <tr data-id="<?= $produit['id'] ?>" data-nom="<?= strtolower(htmlspecialchars($produit['nom'])) ?>" data-categorie="<?= $produit['categorie'] ?>" data-prix="<?= $produit['prix'] ?>" data-stock="<?= $produit['quantite'] ?>" data-expire="<?= $estExpire ? '1' : '0' ?>" data-expiring="<?= $estExpirationProche ? '1' : '0' ?>" data-perishable="<?= $produit['est_perissable'] ? '1' : '0' ?>">
                            <td><?= $produit['id'] ?></td>
                            <td><strong><?= htmlspecialchars($produit['nom']) ?></strong></td>
                            <td><?= $produit['categorie'] ?></td>
                            <td><?= number_format($produit['prix'], 2) ?> €</td>
                            <td class="<?= $produit['quantite'] <= ($produit['stock_minimum'] ?? 5) ? 'text-danger' : '' ?>"><?= $produit['quantite'] ?></td>
                            <td><?= $produit['stock_minimum'] ?? 5 ?></td>
                            <td><?php if($produit['est_perissable'] && $produit['date_expiration']): ?><?= $estExpire ? '<span class="badge-expired">EXPIRÉ</span>' : ($estExpirationProche ? '<span class="badge-expiration">Expire bientôt</span>' : '<span class="badge-expiration">'.date('d/m/Y', strtotime($produit['date_expiration'])).'</span>') ?><?php else: ?><span class="badge-expiration">Non périssable</span><?php endif; ?></td>
                            <td class="actions-cell"><button class="btn-warning-custom" onclick="openEditModal(<?= htmlspecialchars(json_encode($produit), ENT_QUOTES, 'UTF-8') ?>)"><i class="fas fa-edit"></i> Modifier</button><button class="btn-success-custom" onclick='openAjoutStockModal(<?= $produit['id'] ?>, "<?= addslashes($produit['nom']) ?>")'><i class="fas fa-plus-circle"></i> Stock</button><a href="?action=produits&delete_id=<?= $produit['id'] ?>" class="btn-danger-custom" onclick="return confirm('Supprimer ?')"><i class="fas fa-trash"></i> Supprimer</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="editModal" class="modal-edit"><div class="modal-content"><h4><i class="fas fa-edit"></i> Modifier</h4><form method="POST" action="?action=produits" onsubmit="return validateExpirationDate()"><input type="hidden" name="produit_id" id="edit_id"><div class="form-group"><label>Nom</label><input type="text" name="nom" id="edit_nom" class="form-control-custom"></div><div class="form-group"><label>Catégorie</label><select name="categorie" id="edit_categorie" class="form-control-custom"><option>Alimentaire</option><option>Pharmaceutique</option><option>Électronique</option><option>Vêtements</option><option>Autre</option></select></div><div class="form-group"><label>Description</label><input type="text" name="description" id="edit_description" class="form-control-custom"></div><div class="form-group"><label>Prix</label><input type="number" step="0.01" name="prix" id="edit_prix" class="form-control-custom"></div><div class="form-group"><label>Quantité</label><input type="number" name="quantite" id="edit_quantite" class="form-control-custom" min="0"></div><div class="form-group"><label>Stock minimum</label><input type="number" name="stock_minimum" id="edit_stock_minimum" class="form-control-custom"></div><div class="form-group"><label><input type="checkbox" name="est_perissable" id="edit_est_perissable" value="1" onchange="toggleEditDateExpiration()"> Périssable</label></div><div class="form-group" id="edit_date_group"><label>Date expiration</label><input type="date" name="date_expiration" id="edit_date_expiration" class="form-control-custom"></div><div style="text-align:right; margin-top:20px;"><button type="button" onclick="closeModal()" class="btn-secondary-custom">Annuler</button><button type="submit" name="modifier_produit" class="btn-primary-custom">Enregistrer</button></div></form></div></div>
        <?php endif; ?>

        <!-- ========== JOURNAL ========== -->
        <?php if (($activeTab ?? '') == 'journal'): ?>
        <div class="top-header"><div class="page-title"><h1><i class="fas fa-history me-2"></i>Journal complet</h1><p>Historique détaillé</p></div><div class="user-info-dropdown dropdown">
                    <div class="d-flex align-items-center gap-2" data-bs-toggle="dropdown" style="cursor:pointer">
                        <div class="user-avatar"><i class="fas fa-user"></i></div>
                        <div class="text-end">
                            <div class="fw-bold small"><?= htmlspecialchars($currentUser['username'] ?? 'Admin') ?></div>
                            <div class="user-role-badge"><?= ucfirst($currentUser['role'] ?? 'admin') ?></div>
                        </div>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text"><i class="fas fa-envelope"></i> <?= htmlspecialchars($currentUser['email'] ?? 'admin@stock.com') ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a href="?action=logout" class="dropdown-item text-danger"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
                    </ul>
                </div></div>
        <div class="chart-container" style="background:white; border-radius:20px; padding:20px; margin-bottom:30px;"><canvas id="statsChart"></canvas></div>
        <div class="card-modern"><div class="card-header-modern"><h3>Tous les mouvements</h3><div><button onclick="printSection('fullJournalArea')" class="btn-info-custom"><i class="fas fa-print"></i> Imprimer</button><button onclick="window.location.href='?action=export-mouvements'" class="btn-info-custom" style="background:#4caf50;"><i class="fas fa-download"></i> Exporter CSV</button></div></div><div class="table-container" id="fullJournalArea"><table class="table-modern"><thead><tr><th>Date</th><th>Produit</th><th>Catégorie</th><th>Type</th><th>Qté</th><th>Avant</th><th>Après</th><th>Motif</th><th>User</th></td></thead><tbody><?php foreach($journal as $j): ?></td><td><?= date('d/m/Y H:i:s', strtotime($j['date_operation'])) ?></td><td><strong><?= htmlspecialchars($j['produit_nom']) ?></strong></td><td><?= $j['categorie'] ?></td><td><span class="<?= $j['type'] == 'entree' ? 'badge-entree' : 'badge-sortie' ?>"><?= $j['type'] == 'entree' ? 'Entrée' : 'Sortie' ?></span></td><td><?= $j['quantite'] ?></td><td><?= $j['quantite_avant'] ?></td><td><?= $j['quantite_apres'] ?></td><td><?= htmlspecialchars($j['motif'] ?? '-') ?></td><td><?= $j['utilisateur'] ?? 'Admin' ?></td></tr><?php endforeach; ?></tbody></table></div></div>
        <script>new Chart(document.getElementById('statsChart'),{type:'line',data:{labels:['Jan','Fév','Mar','Avr','Mai','Juin','Juil','Aoû','Sep','Oct','Nov','Déc'],datasets:[{label:'Entrées',data:[<?php for($i=1;$i<=12;$i++){$t=0;foreach($journal as $j)if($j['type']=='entree' && date('n',strtotime($j['date_operation']))==$i)$t+=$j['quantite'];echo $t.($i<12?',':'');}?>],borderColor:'#4caf50',backgroundColor:'rgba(76,175,80,0.1)',fill:true,tension:0.4},{label:'Sorties',data:[<?php for($i=1;$i<=12;$i++){$t=0;foreach($journal as $j)if($j['type']=='sortie' && date('n',strtotime($j['date_operation']))==$i)$t+=$j['quantite'];echo $t.($i<12?',':'');}?>],borderColor:'#f44336',backgroundColor:'rgba(244,67,54,0.1)',fill:true,tension:0.4}]},options:{responsive:true,maintainAspectRatio:true}});</script>
        <?php endif; ?>

    </div>
</div>

<script>
    function toggleSidebar() { document.getElementById('sidebar').classList.toggle('active'); }
    
    function printSection(elementId) {
        const content = document.getElementById(elementId).innerHTML;
        const w = window.open('', '_blank');
        w.document.write(`<html><head><title>Impression Stock Pro</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><style>body{padding:30px} table{width:100%;border-collapse:collapse} th,td{border:1px solid #ddd;padding:10px} th{background:#667eea;color:white}</style></head><body><h2>Gestion de Stock & Produit</h2><p>Date: <?= date('d/m/Y H:i:s') ?></p><hr>${content}</body></html>`);
        w.document.close();
        w.print();
    }
    
    function printStocksSection() {
        const content = document.getElementById('printArea').innerHTML;
        const w = window.open('', '_blank');
        w.document.write(`<html><head><title>Journal des stocks</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><style>body{padding:30px} table{width:100%;border-collapse:collapse} th,td{border:1px solid #ddd;padding:10px} th{background:#667eea;color:white}</style></head><body><h2>Journal des mouvements de stock</h2><p>Date: <?= date('d/m/Y H:i:s') ?></p><hr>${content}</body></html>`);
        w.document.close();
        w.print();
    }
    
    function filterStockMouvements(type) {
        const rows = document.querySelectorAll('#stockMouvementsBody tr');
        const btnAll = document.getElementById('filterAllMvt');
        const btnEntree = document.getElementById('filterEntreeMvt');
        const btnSortie = document.getElementById('filterSortieMvt');
        btnAll.classList.remove('active'); btnEntree.classList.remove('active'); btnSortie.classList.remove('active');
        if(type === 'all') btnAll.classList.add('active');
        else if(type === 'entree') btnEntree.classList.add('active');
        else if(type === 'sortie') btnSortie.classList.add('active');
        rows.forEach(row => { const rowType = row.getAttribute('data-type'); if(type === 'all') row.style.display = ''; else row.style.display = rowType === type ? '' : 'none'; });
    }
    
    function filterAndSortProduits() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const categoryFilter = document.getElementById('categorieFilter').value;
        const expirationFilter = document.getElementById('expirationFilter').value;
        const sortBy = document.getElementById('sortSelect').value;
        let rows = Array.from(document.querySelectorAll('#produitsTableBody tr'));
        rows = rows.filter(row => {
            const nom = row.getAttribute('data-nom') || '';
            const categorie = row.getAttribute('data-categorie') || '';
            const estExpire = row.getAttribute('data-expire') === '1';
            const estExpiring = row.getAttribute('data-expiring') === '1';
            const estPerishable = row.getAttribute('data-perishable') === '1';
            const matchSearch = nom.includes(searchTerm);
            const matchCategory = categoryFilter === 'all' || categorie === categoryFilter;
            let matchExpiration = true;
            if(expirationFilter === 'expired') matchExpiration = estExpire;
            else if(expirationFilter === 'expiring') matchExpiration = estExpiring && !estExpire;
            else if(expirationFilter === 'non_perishable') matchExpiration = !estPerishable;
            return matchSearch && matchCategory && matchExpiration;
        });
        rows.sort((a, b) => {
            let aVal, bVal;
            switch(sortBy) {
                case 'name_asc': aVal = a.getAttribute('data-nom'); bVal = b.getAttribute('data-nom'); return aVal.localeCompare(bVal);
                case 'name_desc': aVal = a.getAttribute('data-nom'); bVal = b.getAttribute('data-nom'); return bVal.localeCompare(aVal);
                case 'stock_asc': aVal = parseInt(a.getAttribute('data-stock')); bVal = parseInt(b.getAttribute('data-stock')); return aVal - bVal;
                case 'stock_desc': aVal = parseInt(a.getAttribute('data-stock')); bVal = parseInt(b.getAttribute('data-stock')); return bVal - aVal;
                case 'price_asc': aVal = parseFloat(a.getAttribute('data-prix')); bVal = parseFloat(b.getAttribute('data-prix')); return aVal - bVal;
                case 'price_desc': aVal = parseFloat(a.getAttribute('data-prix')); bVal = parseFloat(b.getAttribute('data-prix')); return bVal - aVal;
                default: return 0;
            }
        });
        const tbody = document.getElementById('produitsTableBody');
        tbody.innerHTML = '';
        rows.forEach(row => tbody.appendChild(row));
        document.getElementById('produitCount').innerText = rows.length;
    }
    
    function resetAllFilters() {
        let searchInput = document.getElementById('searchInput');
        let categorieFilter = document.getElementById('categorieFilter');
        let expirationFilter = document.getElementById('expirationFilter');
        let sortSelect = document.getElementById('sortSelect');
        if(searchInput) searchInput.value = '';
        if(categorieFilter) categorieFilter.value = 'all';
        if(expirationFilter) expirationFilter.value = 'all';
        if(sortSelect) sortSelect.value = 'name_asc';
        filterAndSortProduits();
    }
    
    function validateExpirationDate() {
        let quantite = document.querySelector('input[name="quantite"]');
        if(quantite && parseInt(quantite.value) < 0) {
            alert('La quantité ne peut pas être négative !');
            quantite.value = 0;
            return false;
        }
        
        let editQuantite = document.getElementById('edit_quantite');
        if(editQuantite && parseInt(editQuantite.value) < 0) {
            alert('La quantité ne peut pas être négative !');
            editQuantite.value = 0;
            return false;
        }
        
        let estPerissable = document.getElementById('est_perissable');
        let dateExpiration = document.getElementById('date_expiration');
        if(estPerissable && estPerissable.checked && dateExpiration && dateExpiration.value) {
            let dateExp = new Date(dateExpiration.value);
            let aujourdhui = new Date(); aujourdhui.setHours(0, 0, 0, 0);
            let diffHeures = (dateExp - aujourdhui) / (1000 * 60 * 60);
            if(diffHeures < 0) { alert('Date d\'expiration dans le passé !'); dateExpiration.value = ''; dateExpiration.focus(); return false; }
            if(diffHeures < 48) { alert('Date d\'expiration doit être au moins 48h après aujourd\'hui !'); dateExpiration.value = ''; dateExpiration.focus(); return false; }
        }
        let editEstPerissable = document.getElementById('edit_est_perissable');
        let editDateExpiration = document.getElementById('edit_date_expiration');
        if(editEstPerissable && editEstPerissable.checked && editDateExpiration && editDateExpiration.value) {
            let editDate = new Date(editDateExpiration.value);
            let aujourdhui = new Date(); aujourdhui.setHours(0, 0, 0, 0);
            let diffHeures = (editDate - aujourdhui) / (1000 * 60 * 60);
            if(diffHeures < 0) { alert('Date d\'expiration dans le passé !'); editDateExpiration.value = ''; editDateExpiration.focus(); return false; }
            if(diffHeures < 48) { alert('Date d\'expiration doit être au moins 48h après aujourd\'hui !'); editDateExpiration.value = ''; editDateExpiration.focus(); return false; }
        }
        return true;
    }
    
    function toggleDateExpiration() { let d = document.getElementById('date_expiration_group'); if(d) d.style.display = document.getElementById('est_perissable').checked ? 'block' : 'none'; }
    function toggleEditDateExpiration() { let d = document.getElementById('edit_date_group'); if(d) d.style.display = document.getElementById('edit_est_perissable').checked ? 'block' : 'none'; }
    
    let currentStock = 0;
    const produitSelect = document.getElementById('produit_id');
    const typeSelect = document.getElementById('type');
    const quantiteInput = document.getElementById('quantite');
    const warningDiv = document.getElementById('warningMessage');
    const warningText = document.getElementById('warningText');
    const stockInfo = document.getElementById('stockInfo');
    
    if(produitSelect) {
        produitSelect.addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            currentStock = parseInt(opt.getAttribute('data-stock')) || 0;
            if(stockInfo) stockInfo.innerHTML = `Stock actuel: <strong>${currentStock}</strong> unités`;
            checkStock();
        });
    }
    if(typeSelect) typeSelect.addEventListener('change', checkStock);
    if(quantiteInput) quantiteInput.addEventListener('input', checkStock);
    
    function checkStock() {
        const type = typeSelect ? typeSelect.value : '';
        const quantite = quantiteInput ? parseInt(quantiteInput.value) || 0 : 0;
        const btn = document.querySelector('button[type="submit"]');
        if (type === 'sortie' && quantite > currentStock) {
            if(warningDiv) { warningDiv.style.display = 'block'; warningText.innerHTML = `Stock insuffisant ! Stock: ${currentStock}, Sortie: ${quantite}`; }
            if(btn) btn.disabled = true;
        } else if (type === 'sortie' && currentStock - quantite <= 5 && quantite > 0) {
            if(warningDiv) { warningDiv.style.display = 'block'; warningText.innerHTML = `⚠️ Attention: Il restera ${currentStock - quantite} unités (stock critique)`; }
            if(btn) btn.disabled = false;
        } else {
            if(warningDiv) warningDiv.style.display = 'none';
            if(btn) btn.disabled = false;
        }
    }
    
    function openEditModal(produit) {
        document.getElementById('edit_id').value = produit.id;
        document.getElementById('edit_nom').value = produit.nom;
        document.getElementById('edit_categorie').value = produit.categorie;
        document.getElementById('edit_description').value = produit.description || '';
        document.getElementById('edit_prix').value = produit.prix;
        document.getElementById('edit_quantite').value = produit.quantite;
        if(document.getElementById('edit_stock_minimum')) document.getElementById('edit_stock_minimum').value = produit.stock_minimum || 5;
        const estPerissableVal = produit.est_perissable == 1;
        const editEstPerissable = document.getElementById('edit_est_perissable');
        if(editEstPerissable) editEstPerissable.checked = estPerissableVal;
        const editDateGroup = document.getElementById('edit_date_group');
        if(editDateGroup) editDateGroup.style.display = estPerissableVal ? 'block' : 'none';
        const editDateExp = document.getElementById('edit_date_expiration');
        if(editDateExp && produit.date_expiration) editDateExp.value = produit.date_expiration;
        document.getElementById('editModal').style.display = 'flex';
    }
    
    function closeModal() { document.getElementById('editModal').style.display = 'none'; }
    function openAjoutStockModal(id, nom) { document.getElementById('ajout_stock_id').value = id; document.getElementById('ajout_stock_nom').value = nom; document.getElementById('ajout_stock_quantite').value = ''; document.getElementById('ajoutStockModal').style.display = 'flex'; }
    function closeAjoutModal() { document.getElementById('ajoutStockModal').style.display = 'none'; }
    
    setTimeout(() => { document.querySelectorAll('.alert').forEach(alert => { setTimeout(() => { alert.style.opacity = '0'; setTimeout(() => alert.remove(), 300); }, 4000); }); }, 100);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Modal Ajout Stock Rapide -->
<div id="ajoutStockModal" class="modal-edit" style="display: none;"><div class="modal-content"><h4><i class="fas fa-plus-circle" style="color:#4caf50;"></i> Ajouter au stock</h4><form method="POST" action="?action=produits"><input type="hidden" name="produit_id" id="ajout_stock_id"><div class="form-group"><label>Produit</label><input type="text" id="ajout_stock_nom" class="form-control-custom" readonly></div><div class="form-group"><label>Quantité</label><input type="number" name="quantite_ajout" id="ajout_stock_quantite" class="form-control-custom" required min="1"></div><div class="form-group"><label>Motif</label><input type="text" name="motif_ajout_rapide" class="form-control-custom"></div><div style="text-align:right; margin-top:15px;"><button type="button" onclick="closeAjoutModal()" class="btn-secondary-custom">Annuler</button><button type="submit" name="ajout_stock_rapide" class="btn-primary-custom">Ajouter</button></div></form></div></div>

<!-- Modal Produit Existant -->
<?php if(isset($_SESSION['produit_existant_id']) && !isset($_POST['ajouter_stock_existant'])): ?>
<div id="produitExistantModal" class="modal-edit" style="display: flex;"><div class="modal-content"><h4><i class="fas fa-exclamation-triangle" style="color:#ff9800;"></i> Produit déjà existant</h4><p>Le produit "<strong><?= htmlspecialchars($_SESSION['produit_existant_nom']) ?></strong>" existe déjà.</p><p>Ajouter du stock ?</p><form method="POST" action="?action=produits"><input type="hidden" name="produit_id" value="<?= $_SESSION['produit_existant_id'] ?>"><input type="hidden" name="produit_nom" value="<?= htmlspecialchars($_SESSION['produit_existant_nom']) ?>"><div class="form-group"><label>Quantité</label><input type="number" name="quantite_ajout" class="form-control-custom" required min="1"></div><div class="form-group"><label>Motif</label><input type="text" name="motif_ajout" class="form-control-custom"></div><div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;"><a href="?action=produits" class="btn-secondary-custom" style="text-decoration: none;">Ignorer</a><button type="submit" name="ajouter_stock_existant" class="btn-primary-custom">Ajouter</button></div></form></div></div>
<?php unset($_SESSION['produit_existant_id'], $_SESSION['produit_existant_nom']); ?>
<?php endif; ?>
</body>
</html>