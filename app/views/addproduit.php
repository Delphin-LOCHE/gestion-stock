<?php
// app/views/produits/index.php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits - Gestion Stock Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { position: fixed; left: 0; top: 0; width: 280px; height: 100vh; background: #1a1a2e; color: white; }
        .logo { padding: 30px 25px; font-size: 28px; font-weight: bold; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); background: linear-gradient(135deg, #667eea, #764ba2); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .menu-item { display: flex; align-items: center; padding: 15px 25px; color: rgba(255,255,255,0.8); text-decoration: none; gap: 12px; }
        .menu-item:hover { background: rgba(255,255,255,0.1); color: white; }
        .menu-item.active { background: linear-gradient(135deg, #667eea, #764ba2); color: white; }
        .main-content { margin-left: 280px; padding: 20px; min-height: 100vh; }
        .card { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo"><i class="fas fa-boxes"></i> D-CLIC</div>
        <a href="?action=dashboard" class="menu-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="?action=produits" class="menu-item active"><i class="fas fa-box"></i> Produits</a>
        <a href="?action=stocks" class="menu-item"><i class="fas fa-warehouse"></i> Stock</a>
        <a href="?action=logout" class="menu-item"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </div>
    <div class="main-content">
        <div class="card">
            <h2><i class="fas fa-box me-2"></i> Liste des produits</h2>
            <table class="table table-bordered mt-3">
                <thead>
                    <tr><th>ID</th><th>Nom</th><th>Description</th><th>Prix</th><th>Quantité</th></tr>
                </thead>
                <tbody>
                    <?php foreach($produits as $produit): ?>
                    <tr><td><?= $produit['id'] ?></td><td><?= htmlspecialchars($produit['nom']) ?></td><td><?= htmlspecialchars($produit['description']) ?></td><td><?= number_format($produit['prix'], 2) ?> €</td><td><?= $produit['quantite'] ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <a href="?action=stocks" class="btn btn-primary mt-3">← Retour aux stocks</a>
        </div>
    </div>
</body>
</html>