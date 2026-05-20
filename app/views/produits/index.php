<?php
// app/views/produits/index.php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des produits - Stock Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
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
            transition: all 0.3s;
        }
        .nav-link:hover { background: rgba(255,255,255,0.1); color: white; }
        .nav-link.active { background: linear-gradient(135deg, #667eea, #764ba2); color: white; }
        
        .main-content { margin-left: 280px; padding: 25px 35px; min-height: 100vh; }
        
        .card { background: white; border-radius: 16px; padding: 20px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .card-header { font-size: 1.2rem; font-weight: 600; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #f0f0f0; }
        
        .form-control { border-radius: 8px; border: 1px solid #ddd; padding: 8px 12px; }
        .btn-primary-custom { background: linear-gradient(135deg, #667eea, #764ba2); border: none; color: white; padding: 8px 20px; border-radius: 8px; cursor: pointer; }
        .btn-primary-custom:hover { transform: translateY(-1px); box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
        .btn-warning-custom { background: #ff9800; border: none; color: white; padding: 5px 12px; border-radius: 6px; cursor: pointer; }
        .btn-danger-custom { background: #f44336; border: none; color: white; padding: 5px 12px; border-radius: 6px; cursor: pointer; }
        
        .table-container { overflow-x: auto; }
        .table { width: 100%; border-collapse: collapse; }
        .table th { background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 12px; text-align: left; font-weight: 600; }
        .table td { padding: 12px; border-bottom: 1px solid #eee; }
        .table tr:hover { background: #f8f9fa; }
        
        .row { display: flex; flex-wrap: wrap; gap: 15px; margin-bottom: 15px; }
        .col { flex: 1; min-width: 180px; }
        
        .modal { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 2000; }
        .modal-content { background: white; padding: 25px; border-radius: 16px; width: 450px; max-width: 90%; }
        
        @media (max-width: 992px) { .sidebar { transform: translateX(-100%); transition: transform 0.3s; } .sidebar.active { transform: translateX(0); } .main-content { margin-left: 0; } .menu-toggle { display: block; position: fixed; top: 20px; left: 20px; z-index: 1100; background: #667eea; color: white; border: none; padding: 10px 15px; border-radius: 10px; cursor: pointer; } }
        @media (min-width: 993px) { .menu-toggle { display: none; } }
    </style>
</head>
<body>

<button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('active')"><i class="fas fa-bars"></i> Menu</button>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-boxes fa-2x mb-2"></i>
        <h2>Stock Pro</h2>
        <p>Gestion professionnelle</p>
    </div>
    <ul class="nav-menu">
        <li class="nav-item"><a href="?action=dashboard" class="nav-link"><i class="fas fa-chart-line"></i> Dashboard</a></li>
        <li class="nav-item"><a href="?action=stocks" class="nav-link"><i class="fas fa-warehouse"></i> Gestion des stocks</a></li>
        <li class="nav-item"><a href="?action=produits" class="nav-link active"><i class="fas fa-box"></i> Gestion des produits</a></li>
        <li class="nav-item"><a href="?action=journal" class="nav-link"><i class="fas fa-history"></i> Journal complet</a></li>
        <li class="nav-item"><a href="?action=sites" class="nav-link"><i class="fas fa-store"></i> Sites</a></li>
        <li class="nav-item"><a href="?action=logout" class="nav-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
    </ul>
</div>

<div class="main-content">
    <h2><i class="fas fa-box me-2"></i> Gestion des produits</h2>
    
    <!-- Message flash -->
    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
    <?php endif; ?>
    
    <!-- Formulaire Ajout -->
    <div class="card">
        <div class="card-header"><i class="fas fa-plus-circle me-2"></i> Ajouter un produit</div>
        <form method="POST" action="?action=produits">
            <div class="row">
                <div class="col"><input type="text" name="nom" class="form-control" placeholder="Nom du produit *" required></div>
                <div class="col">
                    <select name="categorie" class="form-control">
                        <option value="Alimentaire">🍎 Alimentaire</option>
                        <option value="Pharmaceutique">💊 Pharmaceutique</option>
                        <option value="Électronique">📱 Électronique</option>
                        <option value="Vêtements">👕 Vêtements</option>
                        <option value="Autre">📦 Autre</option>
                    </select>
                </div>
                <div class="col"><input type="text" name="description" class="form-control" placeholder="Description"></div>
                <div class="col"><input type="number" step="0.01" name="prix" class="form-control" placeholder="Prix (€)"></div>
                <div class="col"><input type="number" name="quantite" class="form-control" placeholder="Quantité" value="0"></div>
                <div class="col"><input type="number" name="stock_minimum" class="form-control" placeholder="Stock minimum" value="5"></div>
                <div class="col"><button type="submit" name="ajouter_produit" class="btn-primary-custom w-100"><i class="fas fa-save"></i> Ajouter</button></div>
            </div>
        </form>
    </div>
    
    <!-- Liste des produits -->
    <div class="card">
        <div class="card-header"><i class="fas fa-list me-2"></i> Liste des produits <span class="badge bg-primary ms-2"><?= count($produits) ?> produit(s)</span></div>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Description</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Seuil</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($produits as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><strong><?= htmlspecialchars($p['nom']) ?></strong></td>
                        <td><?= htmlspecialchars($p['categorie']) ?></td>
                        <td><?= htmlspecialchars($p['description'] ?? '-') ?></td>
                        <td><?= number_format($p['prix'], 2) ?> €</td>
                        <td class="<?= $p['quantite'] <= $p['stock_minimum'] ? 'text-danger fw-bold' : '' ?>"><?= $p['quantite'] ?></td>
                        <td><?= $p['stock_minimum'] ?></td>
                        <td>
                            <button class="btn-warning-custom" onclick='openEditModal(<?= json_encode($p) ?>)'><i class="fas fa-edit"></i> Modifier</button>
                            <a href="?action=produits&delete_id=<?= $p['id'] ?>" class="btn-danger-custom" onclick="return confirm('Supprimer ce produit ?')"><i class="fas fa-trash"></i> Supprimer</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function openEditModal(produit) {
    let modalHtml = `
        <div id="editModal" class="modal">
            <div class="modal-content">
                <h4><i class="fas fa-edit"></i> Modifier le produit</h4>
                <form method="POST" action="?action=produits">
                    <input type="hidden" name="produit_id" value="${produit.id}">
                    <div class="mb-2"><input type="text" name="nom" value="${escapeHtml(produit.nom)}" class="form-control" placeholder="Nom" required></div>
                    <div class="mb-2"><select name="categorie" class="form-control"><option>Alimentaire</option><option>Pharmaceutique</option><option>Électronique</option><option>Vêtements</option><option>Autre</option></select></div>
                    <div class="mb-2"><input type="text" name="description" value="${escapeHtml(produit.description || '')}" class="form-control" placeholder="Description"></div>
                    <div class="mb-2"><input type="number" step="0.01" name="prix" value="${produit.prix}" class="form-control" placeholder="Prix"></div>
                    <div class="mb-2"><input type="number" name="quantite" value="${produit.quantite}" class="form-control" placeholder="Quantité"></div>
                    <div class="mb-2"><input type="number" name="stock_minimum" value="${produit.stock_minimum || 5}" class="form-control" placeholder="Stock minimum"></div>
                    <div class="mt-3">
                        <button type="submit" name="modifier_produit" class="btn-primary-custom">Enregistrer</button>
                        <button type="button" class="btn-secondary-custom" onclick="closeModal()">Annuler</button>
                    </div>
                </form>
            </div>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', modalHtml);
}

function closeModal() {
    document.getElementById('editModal')?.remove();
}

function escapeHtml(str) {
    if(!str) return '';
    return str.replace(/[&<>]/g, function(m) {
        if(m === '&') return '&amp;';
        if(m === '<') return '&lt;';
        if(m === '>') return '&gt;';
        return m;
    });
}
</script>

<style>
.btn-secondary-custom { background: #6c757d; color: white; border: none; padding: 8px 16px; border-radius: 8px; cursor: pointer; margin-left: 8px; }
.btn-secondary-custom:hover { background: #5a6268; }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>