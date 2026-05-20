<?php
// app/views/dashboard/index.php
$content = '
<div class="row">
    <div class="col-md-3"><div class="stat-card"><i class="fas fa-boxes fa-2x text-primary"></i><h3 class="mt-2">'.number_format($totalStock).'</h3><p>Stock total</p></div></div>
    <div class="col-md-3"><div class="stat-card"><i class="fas fa-arrow-down fa-2x text-success"></i><h3 class="mt-2 text-success">+'.number_format($totalEntrees).'</h3><p>Entrées (mois)</p></div></div>
    <div class="col-md-3"><div class="stat-card"><i class="fas fa-arrow-up fa-2x text-danger"></i><h3 class="mt-2 text-danger">-'.number_format($totalSorties).'</h3><p>Sorties (mois)</p></div></div>
    <div class="col-md-3"><div class="stat-card"><i class="fas fa-store fa-2x text-warning"></i><h3 class="mt-2">'.count($sites).'</h3><p>Sites</p></div></div>
</div>

<div class="card">
    <h5><i class="fas fa-box me-2"></i> Derniers produits</h5>
    <table class="table table-bordered">
        <thead class="table-dark"><tr><th>ID</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Stock</th></tr></thead>
        <tbody>';
        foreach(array_slice($produitsRecents, 0, 10) as $p) {
            $content .= '<tr><td>'.$p['id'].'</td><td><strong>'.htmlspecialchars($p['nom']).'</strong></td><td>'.$p['categorie'].'</td><td>'.number_format($p['prix'],2).' €</td><td>'.$p['quantite'].'</td></tr>';
        }
        $content .= '</tbody>
    </table>
</div>

<div class="card">
    <h5><i class="fas fa-history me-2"></i> Derniers mouvements</h5>
    <table class="table table-bordered">
        <thead class="table-dark"><tr><th>Date</th><th>Produit</th><th>Type</th><th>Quantité</th></tr></thead>
        <tbody>';
        foreach($mouvementsRecents as $m) {
            $badge = $m['type'] == 'entree' ? 'badge bg-success' : 'badge bg-danger';
            $content .= '<tr><td>'.date('d/m/Y H:i', strtotime($m['date_operation'])).'</td><td>'.htmlspecialchars($m['produit_nom']).'</td><td><span class="'.$badge.'">'.$m['type'].'</span></td><td>'.$m['quantite'].'</td></tr>';
        }
        $content .= '</tbody>
    </table>
</div>';
?>