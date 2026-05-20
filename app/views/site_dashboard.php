<?php
// app/views/site_dashboard.php
$site_id = $_GET['id'] ?? 0;
$site_nom = urldecode($_GET['nom'] ?? 'Site');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($site_nom) ?> - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .header-site { background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 30px; border-radius: 20px; margin-bottom: 30px; }
        .stat-card { background: white; border-radius: 16px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .lot-card { background: #f8f9fa; border-left: 4px solid #ff9800; padding: 12px; margin-bottom: 10px; border-radius: 8px; }
        .lot-expired { border-left-color: #f44336; background: #ffebee; }
        .btn-back { background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 10px; }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="?action=admin_dashboard" class="btn-back"><i class="fas fa-arrow-left"></i> Retour</a>
        <a href="?action=stocks" class="btn-back"><i class="fas fa-warehouse"></i> Gérer le stock</a>
    </div>
    
    <div class="header-site text-center">
        <i class="fas fa-store fa-3x mb-3"></i>
        <h1><?= htmlspecialchars($site_nom) ?></h1>
        <p class="mb-0">Tableau de bord spécifique</p>
    </div>
    
    <?php if (!empty($alertes)): ?>
    <div class="alert alert-warning">
        <strong><i class="fas fa-exclamation-triangle"></i> Alertes :</strong>
        <?php foreach($alertes as $alerte): ?>
            <div class="<?= $alerte['type'] == 'expire' ? 'alert-danger-card' : 'alert-card' ?> mt-2">
                <?= htmlspecialchars($alerte['message']) ?>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-md-4">
            <div class="stat-card text-center">
                <i class="fas fa-boxes fa-3x text-primary"></i>
                <h2 class="mt-2"><?= number_format($totalStock) ?></h2>
                <p>Articles en stock</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card text-center">
                <i class="fas fa-arrow-down fa-3x text-success"></i>
                <h2 class="mt-2">+<?= number_format($totalEntrees) ?></h2>
                <p>Entrées ce mois</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card text-center">
                <i class="fas fa-arrow-up fa-3x text-danger"></i>
                <h2 class="mt-2">-<?= number_format($totalSorties) ?></h2>
                <p>Sorties ce mois</p>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="stat-card">
                <h4><i class="fas fa-calendar-alt me-2"></i> Produits expirant bientôt</h4>
                <?php if(!empty($lotsExpirant)): ?>
                    <?php foreach($lotsExpirant as $lot): ?>
                    <div class="lot-card">
                        <strong><?= htmlspecialchars($lot['produit_nom']) ?></strong><br>
                        Quantité: <?= $lot['quantite'] ?> unités<br>
                        Expire le: <?= date('d/m/Y', strtotime($lot['date_expiration'])) ?>
                        (<?= $lot['jours_restants'] ?> jours)
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">Aucun produit expirant bientôt</p>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card">
                <h4><i class="fas fa-skull-crosswalk me-2"></i> Produits expirés</h4>
                <?php if(!empty($lotsExpires)): ?>
                    <?php foreach($lotsExpires as $lot): ?>
                    <div class="lot-card lot-expired">
                        <strong><?= htmlspecialchars($lot['produit_nom']) ?></strong><br>
                        Quantité: <?= $lot['quantite'] ?> unités<br>
                       <td><?= date('d/m/Y', strtotime($p['id'] ?? 'now')) ?></td>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">Aucun produit expiré</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>