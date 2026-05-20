<?php
// app/views/stocks/index.php
// Ne pas mettre session_start() ici
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Stocks - Stock Pro</title>
    <!-- TOUT VOTRE CSS ICI -->
</head>
<body>
    <!-- VOTRE SIDEBAR -->
    <div class="sidebar">...</div>
    
    <div class="main-content">
        <!-- MESSAGES FLASH -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?= $_SESSION['message_type'] ?>">
                <?= htmlspecialchars($_SESSION['message']) ?>
            </div>
            <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
        <?php endif; ?>
        
        <!-- STATISTIQUES -->
        <div class="stats-grid">
            <div class="stat-card">
                <h4>Articles en Stock</h4>
                <div class="stat-value"><?= number_format($totalStock ?? 0) ?></div>
            </div>
            <div class="stat-card">
                <h4>Entrées (mois)</h4>
                <div class="stat-value">+<?= number_format($totalEntrees ?? 0) ?></div>
            </div>
            <div class="stat-card">
                <h4>Sorties (mois)</h4>
                <div class="stat-value">-<?= number_format($totalSorties ?? 0) ?></div>
            </div>
            <div class="stat-card">
                <h4>Produits actifs</h4>
                <div class="stat-value"><?= number_format($totalProduits ?? 0) ?></div>
            </div>
        </div>
        
        <!-- ALERTES -->
        <?php if (!empty($alertes)): ?>
        <div class="card">
            <div class="card-header">Alertes Stock Critique</div>
            <?php foreach($alertes as $alerte): ?>
                <div class="alert-item"><?= htmlspecialchars($alerte) ?></div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <!-- FORMULAIRE -->
        <div class="card">
            <div class="card-header">Enregistrer un mouvement</div>
            <form method="POST" action="?action=move">
                <select name="produit_id" required>
                    <option value="">Sélectionnez un produit</option>
                    <?php foreach($produits as $produit): ?>
                        <option value="<?= $produit['id'] ?>" data-stock="<?= $produit['quantite'] ?>">
                            <?= htmlspecialchars($produit['nom']) ?> (Stock: <?= $produit['quantite'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <select name="type" required>
                    <option value="entree">Entrée</option>
                    <option value="sortie">Sortie</option>
                </select>
                
                <input type="number" name="quantite" placeholder="Quantité" required>
                <input type="date" name="date" value="<?= date('Y-m-d') ?>">
                
                <button type="submit">Enregistrer</button>
            </form>
        </div>
        
        <!-- JOURNAL -->
        <div class="card">
            <div class="card-header">Journal des mouvements</div>
            <table>
                <thead>
                    <tr><th>Date</th><th>Produit</th><th>Type</th><th>Quantité</th><th>Utilisateur</th></tr>
                </thead>
                <tbody>
                    <?php foreach($journal as $j): ?>
                    <tr>
                        <td><?= date('d/m/Y H:i', strtotime($j['date_operation'])) ?></td>
                        <td><?= htmlspecialchars($j['produit_nom']) ?></td>
                        <td><?= $j['type'] == 'entree' ? 'Entrée' : 'Sortie' ?></td>
                        <td><?= $j['quantite'] ?></td>
                        <td><?= htmlspecialchars($j['utilisateur'] ?? 'Admin') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        // VOTRE CODE JS ICI
        function exportJournal() {
            window.location.href = '?action=export-mouvements';
        }
    </script>
</body>
</html>