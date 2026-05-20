<?php
// app/views/dashboard.php
?>
<div class="row mb-4">
    <div class="col-md-3"><div class="stat-card"><i class="fas fa-store fa-2x text-primary"></i><h3 class="mt-2"><?= count($sites) ?></h3><p>Sites</p></div></div>
    <div class="col-md-3"><div class="stat-card"><i class="fas fa-boxes fa-2x text-success"></i><h3 class="mt-2"><?= number_format($totalStockGlobal) ?></h3><p>Stock total</p></div></div>
    <div class="col-md-3"><div class="stat-card"><i class="fas fa-arrow-down fa-2x text-success"></i><h3 class="mt-2 text-success">+<?= number_format($totalEntreesGlobal) ?></h3><p>Entrées (mois)</p></div></div>
    <div class="col-md-3"><div class="stat-card"><i class="fas fa-arrow-up fa-2x text-danger"></i><h3 class="mt-2 text-danger">-<?= number_format($totalSortiesGlobal) ?></h3><p>Sorties (mois)</p></div></div>
</div>

<div class="card">
    <div class="card-header"><i class="fas fa-box me-2"></i> Derniers produits</div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>ID</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Stock</th></tr></thead>
            <tbody>
                <?php foreach(array_slice($produitsRecents, 0, 10) as $p): ?>
                <tr><td><?= $p['id'] ?></td><td><strong><?= htmlspecialchars($p['nom']) ?></strong></td><td><?= $p['categorie'] ?></td><td><?= number_format($p['prix'], 2) ?> €</td><td><?= $p['quantite'] ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header"><i class="fas fa-history me-2"></i> Derniers mouvements</div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Date</th><th>Produit</th><th>Type</th><th>Quantité</th></tr></thead>
            <tbody>
                <?php foreach($mouvementsRecents as $m): ?>
                <td><td><?= date('d/m/Y H:i', strtotime($m['date_operation'])) ?></td><td><?= htmlspecialchars($m['produit_nom']) ?></td><td><span class="<?= $m['type'] == 'entree' ? 'badge-entree' : 'badge-sortie' ?>"><?= $m['type'] == 'entree' ? 'Entrée' : 'Sortie' ?></span></td><td><?= $m['quantite'] ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.stat-card { background: white; border-radius: 16px; padding: 20px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
.card { background: white; border-radius: 16px; padding: 20px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
.card-header { font-size: 1.2rem; font-weight: 600; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #f0f0f0; }
.badge-entree { background: #4caf50; color: white; padding: 3px 10px; border-radius: 20px; font-size: 0.7rem; }
.badge-sortie { background: #f44336; color: white; padding: 3px 10px; border-radius: 20px; font-size: 0.7rem; }
</style>