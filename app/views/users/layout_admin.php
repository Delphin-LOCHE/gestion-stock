<?php
// app/views/layout_admin.php - Interface Admin avec gestion des permissions
$currentUser = $_SESSION['user'] ?? null;
$currentUserId = $_SESSION['user_id'] ?? 0;

// Fonction pour vérifier les permissions
function hasPermission($permission) {
    if(!isset($_SESSION['user'])) return false;
    if($_SESSION['user']['role'] == 'super_admin') return true;
    $permissions = $_SESSION['user']['permissions'] ?? [];
    // Si c'est un tableau avec des booléens
    if(is_array($permissions) && isset($permissions[$permission])) {
        return $permissions[$permission] === true;
    }
    return false;
}

// Obtenir les permissions formatées
function getUserPermissions($user) {
    $perms = is_array($user['permissions']) ? $user['permissions'] : json_decode($user['permissions'] ?? '{}', true);
    return $perms;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Gestion de Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{background:#0f0f1a;font-family:'Inter',sans-serif}
        
        .sidebar-admin{
            position:fixed;left:0;top:0;width:280px;height:100vh;
            background:linear-gradient(180deg,#0f0c29,#302b63,#24243e);
            color:#fff;z-index:1000;overflow-y:auto
        }
        .sidebar-header{padding:30px 25px;text-align:center;border-bottom:1px solid rgba(255,255,255,0.1)}
        .sidebar-header h3{font-size:1.4rem;margin-top:10px}
        .nav-admin-link{
            display:flex;align-items:center;padding:14px 25px;color:rgba(255,255,255,0.7);
            text-decoration:none;gap:12px;transition:.3s;border-left:3px solid transparent
        }
        .nav-admin-link:hover{background:rgba(255,255,255,0.1);color:#fff;border-left-color:#667eea}
        .nav-admin-link.active{background:rgba(102,126,234,0.2);color:#fff;border-left-color:#667eea}
        
        .main-content{margin-left:280px;padding:25px 35px;min-height:100vh}
        .top-bar{
            background:rgba(255,255,255,0.03);backdrop-filter:blur(10px);
            border-radius:20px;padding:15px 25px;margin-bottom:25px;
            display:flex;justify-content:space-between;align-items:center;
            border:1px solid rgba(255,255,255,0.05)
        }
        .text-gradient{background:linear-gradient(135deg,#fff,#a8c0ff);-webkit-background-clip:text;background-clip:text;color:transparent}
        .badge-admin{background:rgba(102,126,234,0.2);color:#a8c0ff;padding:5px 12px;border-radius:20px;font-size:0.7rem}
        .stat-card{background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:20px;padding:20px;text-align:center;transition:.3s}
        .stat-card:hover{transform:translateY(-5px)}
        .card-admin{background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:20px;padding:20px;margin-bottom:20px}
        .btn-primary-custom{background:linear-gradient(135deg,#667eea,#764ba2);border:none;padding:8px 20px;border-radius:8px;color:#fff;transition:.3s}
        .btn-primary-custom:hover{transform:translateY(-2px);box-shadow:0 5px 15px rgba(102,126,234,0.4)}
        .btn-sm-custom{padding:5px 12px;font-size:0.75rem;border-radius:6px}
        .table-modern{width:100%;border-collapse:collapse;background:rgba(255,255,255,0.03);border-radius:12px}
        .table-modern th{background:rgba(102,126,234,0.3);padding:12px;color:#fff}
        .table-modern td{padding:12px;border-bottom:1px solid rgba(255,255,255,0.1);color:#ccc}
        .badge-entree{background:#4caf50;padding:3px 10px;border-radius:20px;font-size:0.7rem}
        .badge-sortie{background:#f44336;padding:3px 10px;border-radius:20px;font-size:0.7rem}
        .permission-card{background:rgba(255,255,255,0.03);border-radius:12px;padding:15px;margin-bottom:10px}
        .menu-toggle{display:none}
        @media(max-width:768px){.sidebar-admin{transform:translateX(-100%);transition:.3s}.sidebar-admin.active{transform:translateX(0)}.main-content{margin-left:0}.menu-toggle{display:block;position:fixed;top:15px;left:15px;z-index:1100;background:#667eea;color:#fff;border:none;padding:10px;border-radius:10px;cursor:pointer}}
    </style>
</head>
<body>
<button class="menu-toggle" onclick="document.querySelector('.sidebar-admin').classList.toggle('active')"><i class="fas fa-bars"></i></button>

<div class="sidebar-admin">
    <div class="sidebar-header">
        <i class="fas fa-boxes fa-2x"></i>
        <h3>Stock Pro</h3>
        <span class="badge-admin"><i class="fas fa-shield-alt"></i> <?= ucfirst($currentUser['role'] ?? 'admin') ?></span>
    </div>
    <nav>
        <a href="?action=dashboard" class="nav-admin-link <?= ($activeTab == 'accueil') ? 'active' : '' ?>"><i class="fas fa-chart-line"></i> Dashboard</a>
        <?php if(hasPermission('stocks_read')): ?>
        <a href="?action=stocks" class="nav-admin-link <?= ($activeTab == 'stocks') ? 'active' : '' ?>"><i class="fas fa-warehouse"></i> Gestion des stocks</a>
        <?php endif; ?>
        <?php if(hasPermission('produits_read')): ?>
        <a href="?action=produits" class="nav-admin-link <?= ($activeTab == 'produits') ? 'active' : '' ?>"><i class="fas fa-box"></i> Gestion des produits</a>
        <?php endif; ?>
        <a href="?action=journal" class="nav-admin-link <?= ($activeTab == 'journal') ? 'active' : '' ?>"><i class="fas fa-history"></i> Journal complet</a>
        <?php if(hasPermission('sites_read')): ?>
        <a href="?action=sites" class="nav-admin-link <?= ($activeTab == 'sites') ? 'active' : '' ?>"><i class="fas fa-store"></i> Sites</a>
        <?php endif; ?>
        <?php if($currentUser['role'] == 'super_admin' || hasPermission('users_read')): ?>
        <a href="?action=users" class="nav-admin-link <?= ($activeTab == 'users') ? 'active' : '' ?>"><i class="fas fa-users"></i> Utilisateurs</a>
        <?php endif; ?>
        <a href="?action=logout" class="nav-admin-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </nav>
</div>

<div class="main-content">
    <div class="top-bar">
        <div><h4 class="mb-0 text-gradient"><i class="fas fa-store me-2"></i> Tableau de bord</h4><small style="color:#888"><?= date('l d F Y - H:i') ?></small></div>
        <div class="d-flex align-items-center gap-3">
            <span class="badge-admin"><?= ucfirst($currentUser['role'] ?? 'admin') ?></span>
            <span><i class="fas fa-user-circle fa-2x"></i> <?= htmlspecialchars($currentUser['username'] ?? 'Admin') ?></span>
        </div>
    </div>
    
    <?php if(isset($_SESSION['message'])): ?>
        <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show"><?= $_SESSION['message'] ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
    <?php endif; ?>
    
    <div class="row mb-4">
        <div class="col-md-3"><div class="stat-card"><i class="fas fa-boxes fa-2x text-primary"></i><h2 class="mt-2"><?= number_format($totalStock) ?></h2><p>Stock total</p></div></div>
        <div class="col-md-3"><div class="stat-card"><i class="fas fa-arrow-down fa-2x text-success"></i><h2 class="mt-2 text-success">+<?= number_format($totalEntrees) ?></h2><p>Entrées (mois)</p></div></div>
        <div class="col-md-3"><div class="stat-card"><i class="fas fa-arrow-up fa-2x text-danger"></i><h2 class="mt-2 text-danger">-<?= number_format($totalSorties) ?></h2><p>Sorties (mois)</p></div></div>
        <div class="col-md-3"><div class="stat-card"><i class="fas fa-store fa-2x text-warning"></i><h2 class="mt-2"><?= count($sites) ?></h2><p>Sites actifs</p></div></div>
    </div>
    
    <?php if(!empty($alertes)): ?>
    <div class="card-admin">
        <h5><i class="fas fa-exclamation-triangle text-warning me-2"></i> Alertes stock critique</h5>
        <?php foreach($alertes as $a): ?>
            <div class="alert alert-warning py-2"><?= $a ?></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
    <div class="card-admin">
        <h5><i class="fas fa-box me-2"></i> Derniers produits</h5>
        <div class="table-responsive">
            <table class="table-modern">
                <thead><tr><th>ID</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Stock</th></tr></thead>
                <tbody>
                    <?php foreach(array_slice($produits, 0, 10) as $p): ?>
                    <tr><td><?= $p['id'] ?></td><td><strong><?= htmlspecialchars($p['nom']) ?></strong></td><td><?= $p['categorie'] ?></td><td><?= number_format($p['prix'],2) ?> €</td><td><?= $p['quantite'] ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="card-admin">
        <h5><i class="fas fa-history me-2"></i> Derniers mouvements</h5>
        <div class="table-responsive">
            <table class="table-modern">
                <thead><tr><th>Date</th><th>Produit</th><th>Type</th><th>Quantité</th></tr></thead>
                <tbody>
                    <?php foreach(array_slice($journal, 0, 10) as $j): ?>
                    <tr><td><?= date('d/m/Y H:i', strtotime($j['date_operation'])) ?></td><td><?= htmlspecialchars($j['produit_nom']) ?></td><td><span class="badge-entree"><?= $j['type'] ?></span></td><td><?= $j['quantite'] ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>