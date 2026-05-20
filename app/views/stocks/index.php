<?php
// app/views/stocks/index.php
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Stocks - Stock Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f0f2f5;
            overflow-x: hidden;
        }

        /* ========== SIDEBAR MODERNE ========== */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 2px 0 20px rgba(0,0,0,0.1);
        }

        .sidebar-header {
            padding: 30px 25px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }

        .sidebar-header h2 {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 5px;
        }

        .sidebar-header p {
            font-size: 0.8rem;
            opacity: 0.6;
        }

        .nav-menu {
            list-style: none;
            padding: 0 15px;
        }

        .nav-item {
            margin-bottom: 8px;
        }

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
        }

        .nav-link i {
            width: 24px;
            font-size: 1.2rem;
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(5px);
        }

        .nav-link.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 5px 15px rgba(102,126,234,0.3);
        }

        /* ========== MAIN CONTENT ========== */
        .main-content {
            margin-left: 280px;
            padding: 25px 35px;
            min-height: 100vh;
        }

        /* ========== HEADER ========== */
        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 15px 25px;
            border-radius: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .page-title h1 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1a1a2e;
            margin: 0;
        }

        .page-title p {
            color: #666;
            margin: 5px 0 0;
            font-size: 0.85rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }

        /* ========== STATS CARDS ========== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .stat-card .stat-icon {
            width: 50px;
            height: 50px;
            background: rgba(102,126,234,0.1);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }

        .stat-card .stat-icon i {
            font-size: 1.8rem;
            color: var(--primary);
        }

        .stat-card h4 {
            font-size: 0.85rem;
            color: #888;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-value {
            font-size: 2.2rem;
            font-weight: 800;
            color: #1a1a2e;
        }

        /* ========== CARDS ========== */
        .card-modern {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border: none;
        }

        .card-header-modern {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .card-header-modern h3 {
            font-size: 1.3rem;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-header-modern h3 i {
            color: #667eea;
        }

        /* ========== FORMULAIRE ========== */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .form-group label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            display: block;
        }

        .form-control-custom {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.3s;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102,126,234,0.4);
        }

        .btn-secondary-custom {
            background: #6c757d;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: 600;
        }

        /* ========== ALERTES ========== */
        .alertes-container {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .alert-item-modern {
            background: #fff3cd;
            border-left: 4px solid #ff9800;
            padding: 12px 18px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
            min-width: 250px;
        }

        .alert-item-modern i {
            color: #ff9800;
            font-size: 1.2rem;
        }

        /* ========== TABLEAU ========== */
        .table-container {
            overflow-x: auto;
            border-radius: 16px;
        }

        .table-modern {
            width: 100%;
            border-collapse: collapse;
        }

        .table-modern thead {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .table-modern th {
            padding: 15px;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table-modern td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .table-modern tbody tr:hover {
            background: #f8f9fa;
        }

        .badge-entree {
            background: #4caf50;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-sortie {
            background: #f44336;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* ========== BOUTONS ACTION ========== */
        .action-buttons {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }

        .btn-action {
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-print {
            background: #2196f3;
            color: white;
            border: none;
        }

        .btn-export {
            background: #4caf50;
            color: white;
            border: none;
        }

        .btn-refresh {
            background: #ff9800;
            color: white;
            border: none;
        }

        .btn-action:hover {
            transform: translateY(-2px);
            filter: brightness(1.05);
        }

        /* ========== MODAL IMPRESSION ========== */
        .modal-print {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
            padding: 30px;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 992px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .menu-toggle {
                display: block;
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 1100;
                background: #667eea;
                color: white;
                border: none;
                padding: 10px;
                border-radius: 10px;
            }
        }

        @media (min-width: 993px) {
            .menu-toggle {
                display: none;
            }
        }

        /* ========== CHART ========== */
        .chart-container {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 30px;
        }

        canvas {
            max-height: 300px;
        }
    </style>
</head>
<body>

<!-- Mobile Menu Toggle -->
<button class="menu-toggle" onclick="toggleSidebar()">
    <i class="fas fa-bars"></i>
</button>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-boxes fa-2x mb-2" style="background: linear-gradient(135deg, #667eea, #764ba2); -webkit-background-clip: text; background-clip: text; color: transparent;"></i>
        <h2>Stock Pro</h2>
        <p>Gestion professionnelle</p>
        <div class="mt-3">
            <span style="font-size: 0.8rem; opacity: 0.7;">
                <i class="fas fa-user"></i> Administrateur
            </span>
        </div>
    </div>
    <ul class="nav-menu">
        <li class="nav-item">
            <a href="?action=dashboard" class="nav-link" onclick="setActive(this)">
                <i class="fas fa-tachometer-alt"></i> Tableau de bord
            </a>
        </li>
        <li class="nav-item">
            <a href="?action=produits" class="nav-link" onclick="setActive(this)">
                <i class="fas fa-box"></i> Produits
            </a>
        </li>
        <li class="nav-item">
            <a href="?action=stocks" class="nav-link active" onclick="setActive(this)">
                <i class="fas fa-warehouse"></i> Stock
            </a>
        </li>
        <li class="nav-item">
            <a href="?action=journal" class="nav-link" onclick="setActive(this)">
                <i class="fas fa-history"></i> Journal complet
            </a>
        </li>
        <li class="nav-item">
            <a href="?action=logout" class="nav-link">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">
    <!-- Top Header -->
    <div class="top-header">
        <div class="page-title">
            <h1>Gestion des Stocks</h1>
            <p><i class="fas fa-calendar-alt"></i> <?= date('l d F Y', strtotime('now')) ?></p>
        </div>
        <div class="user-info">
            <div class="user-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div>
                <strong>Admin</strong>
                <p class="mb-0 text-muted" style="font-size: 0.75rem;">Administrateur</p>
            </div>
        </div>
    </div>

    <!-- Messages flash -->
    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show" role="alert" style="border-radius: 15px;">
            <i class="fas <?= $_SESSION['message_type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle' ?> me-2"></i>
            <?= htmlspecialchars($_SESSION['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
    <?php endif; ?>

    <!-- Statistiques -->
    <div class="stats-grid">
        <div class="stat-card" style="--primary: #667eea">
            <div class="stat-icon">
                <i class="fas fa-cubes"></i>
            </div>
            <h4>Articles en Stock</h4>
            <div class="stat-value"><?= number_format($totalStock ?? 0) ?></div>
            <small class="text-muted"><i class="fas fa-chart-line"></i> Unités totales</small>
        </div>
        
        <div class="stat-card" style="--primary: #4caf50">
            <div class="stat-icon">
                <i class="fas fa-arrow-down"></i>
            </div>
            <h4>Entrées (mois)</h4>
            <div class="stat-value" style="color: #4caf50;">+<?= number_format($totalEntrees ?? 0) ?></div>
            <small class="text-muted"><i class="fas fa-calendar"></i> Ce mois</small>
        </div>
        
        <div class="stat-card" style="--primary: #f44336">
            <div class="stat-icon">
                <i class="fas fa-arrow-up"></i>
            </div>
            <h4>Sorties (mois)</h4>
            <div class="stat-value" style="color: #f44336;">-<?= number_format($totalSorties ?? 0) ?></div>
            <small class="text-muted"><i class="fas fa-calendar"></i> Ce mois</small>
        </div>
        
        <div class="stat-card" style="--primary: #ff9800">
            <div class="stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <h4>Produits actifs</h4>
            <div class="stat-value"><?= number_format($totalProduits ?? 0) ?></div>
            <small class="text-muted"><i class="fas fa-tag"></i> En catalogue</small>
        </div>
    </div>

    <!-- Graphique -->
    <div class="chart-container">
        <canvas id="stockChart"></canvas>
    </div>

    <!-- Alertes Stock -->
    <?php if (!empty($alertes)): ?>
    <div class="card-modern">
        <div class="card-header-modern">
            <h3><i class="fas fa-exclamation-triangle" style="color: #ff9800;"></i> Alertes Stock Critique</h3>
            <span class="badge" style="background: #ff9800; color: white; padding: 5px 12px; border-radius: 20px;"><?= count($alertes) ?> alerte(s)</span>
        </div>
        <div class="alertes-container">
            <?php foreach($alertes as $alerte): ?>
                <div class="alert-item-modern">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= htmlspecialchars($alerte) ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Formulaire Mouvement Stock -->
    <div class="card-modern">
        <div class="card-header-modern">
            <h3><i class="fas fa-exchange-alt" style="color: #667eea;"></i> Enregistrer un mouvement</h3>
            <small class="text-muted">Entrée ou sortie de stock</small>
        </div>
        
        <form method="POST" action="?action=move" id="stockForm">
            <div class="form-grid">
                <div class="form-group">
                    <label><i class="fas fa-barcode"></i> Produit </label>
                    <select name="produit_id" id="produit_id" class="form-control-custom" required>
                        <option value="">-- Sélectionnez un produit --</option>
                        <?php foreach($produits as $produit): ?>
                            <option value="<?= $produit['id'] ?>" data-stock="<?= $produit['quantite'] ?>">
                                <?= htmlspecialchars($produit['nom']) ?> (Stock: <?= $produit['quantite'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-balance-scale"></i> Type d'opération *</label>
                    <select name="type" id="type" class="form-control-custom" required>
                        <option value="">-- Sélectionnez --</option>
                        <option value="entree">📥 Entrée (Réapprovisionnement)</option>
                        <option value="sortie">📤 Sortie (Vente/Utilisation)</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-cubes"></i> Quantité </label>
                    <input type="number" name="quantite" id="quantite" class="form-control-custom" required 
                           min="1" step="1" placeholder="Saisir la quantité">
                    <small id="stockInfo" class="text-muted"></small>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-calendar-alt"></i> Date</label>
                    <input type="date" name="date" class="form-control-custom" value="<?= date('Y-m-d') ?>">
                </div>
            </div>
            
            <div id="warningMessage" style="display: none; margin: 15px 0; padding: 12px; background: #fff3cd; border-radius: 12px; color: #856404;">
                <i class="fas fa-exclamation-triangle"></i>
                <span id="warningText"></span>
            </div>
            
            <div style="text-align: right; margin-top: 20px;">
                <button type="reset" class="btn-secondary-custom">
                    <i class="fas fa-undo-alt"></i> Réinitialiser
                </button>
                <button type="submit" name="enregistrer_mouvement" class="btn-primary-custom ms-2">
                    <i class="fas fa-save"></i> Enregistrer le mouvement
                </button>
            </div>
        </form>
    </div>
    
    <!-- Journal des Mouvements -->
    <div class="card-modern">
        <div class="card-header-modern">
            <h3><i class="fas fa-history" style="color: #667eea;"></i> Journal des mouvements</h3>
            <div class="action-buttons" style="margin-bottom: 0;">
                <button onclick="printJournal()" class="btn-action btn-print">
                    <i class="fas fa-print"></i> Imprimer
                </button>
                <button onclick="exportJournal()" class="btn-action btn-export">
                    <i class="fas fa-download"></i> Exporter CSV
                </button>
                <button onclick="window.location.reload()" class="btn-action btn-refresh">
                    <i class="fas fa-sync-alt"></i> Actualiser
                </button>
            </div>
        </div>
        
        <div class="table-container" id="printArea">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th><i class="fas fa-calendar-alt"></i> Date</th>
                        <th><i class="fas fa-box"></i> Produit</th>
                        <th><i class="fas fa-tag"></i> Type</th>
                        <th><i class="fas fa-cubes"></i> Quantité</th>
                        <th><i class="fas fa-hashtag"></i> Référence</th>
                        <th><i class="fas fa-user"></i> Utilisateur</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($journal)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 50px;">
                                <i class="fas fa-history fa-3x" style="color: #ccc;"></i>
                                <p style="margin-top: 10px;">Aucun mouvement enregistré</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($journal as $j): ?>
                            <tr>
                                <td>
                                    <i class="fas fa-calendar-alt text-muted"></i>
                                    <?= date('d/m/Y H:i', strtotime($j['date_operation'])) ?>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($j['produit_nom']) ?></strong>
                                </td>
                                <td>
                                    <?php if($j['type'] == 'entree'): ?>
                                        <span class="badge-entree">
                                            <i class="fas fa-arrow-down"></i> Entrée
                                        </span>
                                    <?php else: ?>
                                        <span class="badge-sortie">
                                            <i class="fas fa-arrow-up"></i> Sortie
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="<?= $j['type'] == 'entree' ? 'text-success' : 'text-danger' ?>">
                                    <strong><?= $j['type'] == 'entree' ? '+' : '-' ?> <?= $j['quantite'] ?></strong>
                                </td>
                                <td>
                                    <small class="text-muted">#<?= $j['id'] ?></small>
                                </td>
                                <td>
                                    <i class="fas fa-user"></i> <?= htmlspecialchars($j['utilisateur'] ?? 'Admin') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if (!empty($journal)): ?>
        <div style="margin-top: 20px; text-align: center;">
            <small class="text-muted">
                <i class="fas fa-chart-bar"></i> Total: <?= count($journal) ?> mouvement(s)
            </small>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Impression -->
<div id="printModal" class="modal-print">
    <div class="modal-content">
        <h4><i class="fas fa-print"></i> Impression</h4>
        <p>Voulez-vous imprimer le journal des mouvements ?</p>
        <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
            <button onclick="closeModal()" class="btn-secondary-custom">Annuler</button>
            <button onclick="confirmPrint()" class="btn-primary-custom">Imprimer</button>
        </div>
    </div>
</div>

<script>
    // Graphique
    const ctx = document.getElementById('stockChart').getContext('2d');
    const stockChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'],
            datasets: [
                {
                    label: 'Entrées',
                    data: [12, 19, 15, 17, 14, 20, 25, 22, 18, 16, 20, 24],
                    borderColor: '#4caf50',
                    backgroundColor: 'rgba(76, 175, 80, 0.1)',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Sorties',
                    data: [8, 12, 10, 14, 11, 15, 18, 16, 13, 12, 15, 18],
                    borderColor: '#f44336',
                    backgroundColor: 'rgba(244, 67, 54, 0.1)',
                    tension: 0.4,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Évolution des mouvements de stock 2024'
                }
            }
        }
    });

    let currentStock = 0;
    
    // Validation en temps réel
    const produitSelect = document.getElementById('produit_id');
    const typeSelect = document.getElementById('type');
    const quantiteInput = document.getElementById('quantite');
    const warningDiv = document.getElementById('warningMessage');
    const warningText = document.getElementById('warningText');
    const stockInfo = document.getElementById('stockInfo');
    
    if(produitSelect) {
        produitSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            currentStock = parseInt(selectedOption.getAttribute('data-stock')) || 0;
            stockInfo.innerHTML = `Stock actuel: <strong>${currentStock}</strong> unités`;
            checkStock();
        });
    }
    
    if(typeSelect) typeSelect.addEventListener('change', checkStock);
    if(quantiteInput) quantiteInput.addEventListener('input', checkStock);
    
    function checkStock() {
        const type = typeSelect ? typeSelect.value : '';
        const quantite = quantiteInput ? parseInt(quantiteInput.value) || 0 : 0;
        
        if (type === 'sortie' && quantite > currentStock) {
            warningDiv.style.display = 'block';
            warningText.innerHTML = `Stock insuffisant ! Stock actuel: ${currentStock}, Sortie demandée: ${quantite}`;
            document.querySelector('button[type="submit"]').disabled = true;
        } else if (type === 'sortie' && currentStock - quantite <= 5 && quantite > 0) {
            warningDiv.style.display = 'block';
            warningText.innerHTML = `⚠️ Attention: Après cette sortie, il restera ${currentStock - quantite} unités (stock critique)`;
            document.querySelector('button[type="submit"]').disabled = false;
        } else {
            warningDiv.style.display = 'none';
            if(document.querySelector('button[type="submit"]')) {
                document.querySelector('button[type="submit"]').disabled = false;
            }
        }
    }
    
    function exportJournal() {
        window.location.href = '?action=export-mouvements';
    }
    
    function printJournal() {
        document.getElementById('printModal').style.display = 'flex';
    }
    
    function closeModal() {
        document.getElementById('printModal').style.display = 'none';
    }
    
    function confirmPrint() {
        closeModal();
        const printContent = document.getElementById('printArea').innerHTML;
        const originalContent = document.body.innerHTML;
        
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <html>
            <head>
                <title>Journal des mouvements - Stock</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                <style>
                    body { padding: 30px; font-family: Arial, sans-serif; }
                    table { width: 100%; border-collapse: collapse; }
                    th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
                    th { background: #667eea; color: white; }
                    h2 { color: #667eea; margin-bottom: 20px; }
                </style>
            </head>
            <body>
                <h2><i class="fas fa-boxes"></i> Stock - Journal des mouvements</h2>
                <p>Date d'impression: <?= date('d/m/Y H:i:s') ?></p>
                <hr>
                ${printContent}
                <hr>
                <p><small>Document généré automatiquement par Stock </small></p>
            </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.print();
    }
    
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
    }
    
    function setActive(element) {
        document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.remove('active');
        });
        element.classList.add('active');
    }
    
    // Auto fermeture des messages
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            }, 4000);
        });
    }, 100);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>