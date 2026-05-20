<?php
// app/views/sites/index.php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des sites - Stock & Produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { padding: 20px; max-width: 1400px; margin: 0 auto; }
        .card { border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 25px; border: none; }
        .card-header { background: linear-gradient(135deg, #667eea, #764ba2); color: white; border-radius: 15px 15px 0 0; padding: 15px 20px; }
        .btn-site { background: linear-gradient(135deg, #667eea, #764ba2); border: none; color: white; }
        .btn-site:hover { background: linear-gradient(135deg, #5a67d8, #6b46a0); }
        .table th { background: #f8f9fa; }
        .sidebar-mini {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            z-index: 1000;
            overflow-y: auto;
            padding: 20px 0;
        }
        .sidebar-mini h3 { font-size: 1.3rem; text-align: center; margin-bottom: 20px; }
        .sidebar-mini a {
            display: block;
            padding: 12px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
        }
        .sidebar-mini a:hover { background: rgba(255,255,255,0.1); color: white; }
        .sidebar-mini a i { width: 25px; margin-right: 10px; }
        .main-content-site { margin-left: 260px; padding: 20px; }
        @media (max-width: 768px) {
            .sidebar-mini { transform: translateX(-100%); }
            .main-content-site { margin-left: 0; }
            .menu-toggle-site { display: block; position: fixed; top: 15px; left: 15px; z-index: 1100; background: #667eea; color: white; border: none; padding: 8px 15px; border-radius: 8px; cursor: pointer; }
        }
        @media (min-width: 769px) { .menu-toggle-site { display: none; } }
    </style>
</head>
<body>

<button class="menu-toggle-site" onclick="toggleSidebarSite()"><i class="fas fa-bars"></i> Menu</button>

<div class="sidebar-mini" id="sidebarSite">
    <div style="text-align: center; padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.1);">
        <i class="fas fa-boxes fa-2x mb-2"></i>
        <h3>Gestion de Stock<br>& Produit</h3>
        <small>Administrateur</small>
    </div>
    <a href="?action=accueil"><i class="fas fa-home"></i> Accueil</a>
    <a href="?action=stocks"><i class="fas fa-warehouse"></i> Gestion des stocks</a>
    <a href="?action=produits"><i class="fas fa-box"></i> Gestion des produits</a>
    <a href="?action=journal"><i class="fas fa-history"></i> Journal complet</a>
    <a href="?action=sites" style="background: rgba(102,126,234,0.3);"><i class="fas fa-store"></i> Sites</a>
    <a href="?action=logout"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
</div>

<div class="main-content-site">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-store me-2"></i> Gestion des sites</h2>
            <a href="?action=accueil" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
        </div>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show" role="alert">
                <i class="fas <?= $_SESSION['message_type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle' ?> me-2"></i>
                <?= htmlspecialchars($_SESSION['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
        <?php endif; ?>
        
        <!-- Formulaire Ajout Site -->
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i> Ajouter un site</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="?action=site-add" class="row g-3">
                    <div class="col-md-4"><input type="text" name="nom" class="form-control" placeholder="Nom du site *" required></div>
                    <div class="col-md-4"><input type="text" name="ville" class="form-control" placeholder="Ville *" required></div>
                    <div class="col-md-4"><input type="text" name="adresse" class="form-control" placeholder="Adresse"></div>
                    <div class="col-md-3"><input type="text" name="telephone" class="form-control" placeholder="Téléphone"></div>
                    <div class="col-md-3"><input type="email" name="email" class="form-control" placeholder="Email"></div>
                    <div class="col-md-3"><input type="text" name="responsable" class="form-control" placeholder="Responsable"></div>
                    <div class="col-md-3"><button type="submit" class="btn btn-site w-100"><i class="fas fa-save"></i> Ajouter</button></div>
                </form>
            </div>
        </div>
        
        <!-- Liste des sites -->
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-list me-2"></i> Liste des sites</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th><th>Nom</th><th>Ville</th><th>Adresse</th><th>Téléphone</th><th>Responsable</th><th>Stock</th><th>Entrées</th><th>Sorties</th><th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($sites as $site): ?>
                            <tr>
                                <td><?= $site['id'] ?></td>
                                <td><strong><?= htmlspecialchars($site['nom']) ?></strong></td>
                                <td><?= htmlspecialchars($site['ville']) ?></td>
                                <td><?= htmlspecialchars($site['adresse'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($site['telephone'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($site['responsable'] ?? '-') ?></td>
                                <td class="text-primary fw-bold"><?= number_format($stats[$site['id']]['total_stock'] ?? 0) ?></td>
                                <td class="text-success">+<?= number_format($stats[$site['id']]['entrees'] ?? 0) ?></td>
                                <td class="text-danger">-<?= number_format($stats[$site['id']]['sorties'] ?? 0) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $site['id'] ?>" title="Modifier"><i class="fas fa-edit"></i></button>
                                    <a href="?action=site-delete&id=<?= $site['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce site ?')" title="Supprimer"><i class="fas fa-trash"></i></a>
                                    <form method="POST" action="?action=site-select" style="display:inline-block;">
                                        <input type="hidden" name="site_id" value="<?= $site['id'] ?>">
                                        <input type="hidden" name="site_nom" value="<?= htmlspecialchars($site['nom']) ?>">
                                        <button type="submit" class="btn btn-sm btn-success" title="Sélectionner"><i class="fas fa-check-circle"></i></button>
                                    </form>
                                </td>
                                
                                <!-- Modal Modification -->
                                <div class="modal fade" id="editModal<?= $site['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-warning text-white">
                                                <h5 class="modal-title"><i class="fas fa-edit"></i> Modifier le site</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST" action="?action=site-update">
                                                <div class="modal-body">
                                                    <input type="hidden" name="id" value="<?= $site['id'] ?>">
                                                    <div class="mb-3"><label>Nom</label><input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($site['nom']) ?>" required></div>
                                                    <div class="mb-3"><label>Ville</label><input type="text" name="ville" class="form-control" value="<?= htmlspecialchars($site['ville']) ?>" required></div>
                                                    <div class="mb-3"><label>Adresse</label><input type="text" name="adresse" class="form-control" value="<?= htmlspecialchars($site['adresse'] ?? '') ?>"></div>
                                                    <div class="mb-3"><label>Téléphone</label><input type="text" name="telephone" class="form-control" value="<?= htmlspecialchars($site['telephone'] ?? '') ?>"></div>
                                                    <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($site['email'] ?? '') ?>"></div>
                                                    <div class="mb-3"><label>Responsable</label><input type="text" name="responsable" class="form-control" value="<?= htmlspecialchars($site['responsable'] ?? '') ?>"></div>
                                                    <div class="mb-3"><label><input type="checkbox" name="est_actif" value="1" <?= $site['est_actif'] ? 'checked' : '' ?>> Site actif</label></div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                    <button type="submit" name="modifier_site" class="btn btn-primary">Enregistrer</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Site actuellement sélectionné -->
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i> <strong>Site actif :</strong> 
            <?php if(isset($_SESSION['current_site_id'])): ?>
                <span class="badge bg-primary"><?= htmlspecialchars($_SESSION['current_site_nom']) ?></span>
            <?php else: ?>
                <span class="text-muted">Aucun - Veuillez en sélectionner un</span>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function toggleSidebarSite() {
        document.getElementById('sidebarSite').classList.toggle('active');
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>