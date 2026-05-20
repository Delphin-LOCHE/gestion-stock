<?php
// app/views/layout_user.php - Interface Utilisateur avec permissions
$currentUser = $_SESSION['user'] ?? null;
function hasPermission($permission) {
    if(!isset($_SESSION['user'])) return false;
    $perms = $_SESSION['user']['permissions'] ?? [];
    if(is_array($perms) && isset($perms[$permission])) {
        return $perms[$permission] === true;
    }
    return false;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Utilisateur - Gestion de Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{background:#e8f4f8;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif}
        
        .sidebar-user{
            position:fixed;left:0;top:0;width:260px;height:100vh;
            background:linear-gradient(180deg,#1e3c72,#2a5298);
            color:#fff;z-index:1000;overflow-y:auto
        }
        .sidebar-header{padding:25px;text-align:center;border-bottom:1px solid rgba(255,255,255,0.1)}
        .sidebar-header h4{font-size:1.2rem}
        .nav-user-link{
            display:flex;align-items:center;padding:12px 20px;color:rgba(255,255,255,0.85);
            text-decoration:none;gap:12px;transition:.3s;border-radius:10px;margin:5px 15px
        }
        .nav-user-link:hover{background:rgba(255,255,255,0.1)}
        .nav-user-link.active{background:rgba(255,255,255,0.2)}
        
        .main-content-user{margin-left:260px;padding:20px}
        .top-bar-user{
            background:#fff;border-radius:12px;padding:15px 20px;margin-bottom:20px;
            border-left:4px solid #2a5298;box-shadow:0 2px 10px rgba(0,0,0,0.05)
        }
        .stat-card-user{background:#fff;border-radius:15px;padding:20px;text-align:center;box-shadow:0 2px 10px rgba(0,0,0,0.05);transition:.3s}
        .stat-card-user:hover{transform:translateY(-3px)}
        .card-user{background:#fff;border-radius:15px;padding:20px;margin-bottom:20px;box-shadow:0 2px 10px rgba(0,0,0,0.05)}
        .badge-entree{background:#4caf50;color:#fff;padding:3px 10px;border-radius:20px;font-size:0.7rem}
        .badge-sortie{background:#f44336;color:#fff;padding:3px 10px;border-radius:20px;font-size:0.7rem}
        .permission-tag{background:#e9ecef;color:#495057;padding:2px 8px;border-radius:12px;font-size:0.7rem;margin:2px;display:inline-block}
        .menu-toggle{display:none}
        @media(max-width:768px){.sidebar-user{transform:translateX(-100%);transition:.3s}.sidebar-user.active{transform:translateX(0)}.main-content-user{margin-left:0}.menu-toggle{display:block;position:fixed;top:15px;left:15px;z-index:1100;background:#2a5298;color:#fff;border:none;padding:8px 12px;border-radius:8px;cursor:pointer}}
    </style>
</head>
<body>
<button class="menu-toggle" onclick="document.querySelector('.sidebar-user').classList.toggle('active')"><i class="fas fa-bars"></i></button>

<div class="sidebar-user">
    <div class="sidebar-header">
        <i class="fas fa-boxes fa-2x"></i>
        <h4>Stock Pro</h4>
        <small>Compte: <?= ucfirst($currentUser['role'] ?? 'user') ?></small>
    </div>
    <nav>
        <a href="?action=dashboard" class="nav-user-link active"><i class="fas fa-chart-line"></i> Dashboard</a>
        <?php if(hasPermission('stocks_read')): ?>
        <a href="?action=stocks" class="nav-user-link"><i class="fas fa-warehouse"></i> Consulter les stocks</a>
        <?php endif; ?>
        <?php if(hasPermission('produits_read')): ?>
        <a href="?action=produits" class="nav-user-link"><i class="fas fa-box"></i> Consulter les produits</a>
        <?php endif; ?>
        <a href="?action=logout" class="nav-user-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </nav>
</div>

<div class="main-content-user">
    <div class="top-bar-user">
        <h5 class="mb-0"><i class="fas fa-store me-2" style="color:#2a5298"></i> Tableau de bord</h5>
        <small>Bienvenue, <?= htmlspecialchars($currentUser['nom'] ?? $currentUser['username']) ?> - <?= date('d/m/Y H:i') ?></small>
    </div>
    
    <?php if(isset($_SESSION['message'])): ?>
        <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show"><?= $_SESSION['message'] ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
    <?php endif; ?>
    
    <!-- Affichage des permissions de l'utilisateur -->
    <div class="card-user">
        <h6><i class="fas fa-key me-2"></i> Vos droits d'accès</h6>
        <div>
            <?php if(hasPermission('stocks_create')): ?><span class="permission-tag"><i class="fas fa-plus-circle"></i> Créer des stocks</span><?php endif; ?>
            <?php if(hasPermission('stocks_read')): ?><span class="permission-tag"><i class="fas fa-eye"></i> Voir les stocks</span><?php endif; ?>
            <?php if(hasPermission('stocks_update')): ?><span class="permission-tag"><i class="fas fa-edit"></i> Modifier les stocks</span><?php endif; ?>
            <?php if(hasPermission('stocks_delete')): ?><span class="permission-tag"><i class="fas fa-trash"></i> Supprimer des stocks</span><?php endif; ?>
            <?php if(hasPermission('produits_create')): ?><span class="permission-tag"><i class="fas fa-plus-circle"></i> Créer des produits</span><?php endif; ?>
            <?php if(hasPermission('produits_read')): ?><span class="permission-tag"><i class="fas fa-eye"></i> Voir les produits</span><?php endif; ?>
            <?php if(hasPermission('produits_update')): ?><span class="permission-tag"><i class="fas fa-edit"></i> Modifier des produits</span><?php endif; ?>
            <?php if(hasPermission('produits_delete')): ?><span class="permission-tag"><i class="fas fa-trash"></i> Supprimer des produits</span><?php endif; ?>
            <?php if(hasPermission('export')): ?><span class="permission-tag"><i class="fas fa-download"></i> Exporter les données</span><?php endif; ?>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-4"><div class="stat-card-user"><i class="fas fa-boxes fa-2x text-primary"></i><h3 class="mt-2"><?= number_format($totalStock) ?></h3><p>Stock total</p></div></div>
        <div class="col-md-4"><div class="stat-card-user"><i class="fas fa-arrow-down fa-2x text-success"></i><h3 class="mt-2 text-success">+<?= number_format($totalEntrees) ?></h3><p>Entrées du mois</p></div></div>
        <div class="col-md-4"><div class="stat-card-user"><i class="fas fa-arrow-up fa-2x text-danger"></i><h3 class="mt-2 text-danger">-<?= number_format($totalSorties) ?></h3><p>Sorties du mois</p></div></div>
    </div>
    
    <?php if(!empty($alertes)): ?>
    <div class="card-user">
        <h6><i class="fas fa-exclamation-triangle text-warning me-2"></i> Alertes stock</h6>
        <?php foreach(array_slice($alertes, 0, 3) as $a): ?>
            <div class="alert alert-warning py-2"><?= $a ?></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
    <div class="card-user">
        <h6><i class="fas fa-box me-2"></i> Derniers produits</h6>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light"><tr><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Stock</th></tr></thead>
                <tbody>
                    <?php foreach(array_slice($produits, 0, 5) as $p): ?>
                    <tr><td><strong><?= htmlspecialchars($p['nom']) ?></strong></td><td><?= $p['categorie'] ?></td><td><?= number_format($p['prix'],2) ?> €</td><td><?= $p['quantite'] ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="card-user">
        <h6><i class="fas fa-history me-2"></i> Derniers mouvements</h6>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light"><td><th>Date</th><th>Produit</th><th>Type</th><th>Quantité</th></tr></thead>
                <tbody>
                    <?php foreach(array_slice($journal, 0, 5) as $j): ?>
                    <tr><td><?= date('d/m/Y H:i', strtotime($j['date_operation'])) ?></td><td><?= htmlspecialchars($j['produit_nom']) ?></td><td><span class="badge-entree"><?= $j['type'] ?></span></td><td><?= $j['quantite'] ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="alert alert-info mt-3">
        <i class="fas fa-info-circle me-2"></i> Vos droits d'accès ont été définis par l'administrateur.
        <?php if(!hasPermission('stocks_create') && !hasPermission('stocks_update')): ?>
            Vous êtes en mode consultation uniquement.
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>