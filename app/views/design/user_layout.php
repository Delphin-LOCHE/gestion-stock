<?php
// app/views/design/user_layout.php
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User - Gestion de Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #e8f4f8; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            z-index: 1000;
            overflow-y: auto;
        }
        .sidebar-header { padding: 25px 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header h3 { font-size: 1.2rem; margin-top: 10px; }
        .nav-menu { list-style: none; padding: 0 15px; margin-top: 20px; }
        .nav-link {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            border-radius: 10px;
            gap: 10px;
        }
        .nav-link:hover { background: rgba(255,255,255,0.1); }
        .nav-link.active { background: rgba(255,255,255,0.2); }
        .main-content { margin-left: 260px; padding: 20px; min-height: 100vh; }
        .top-bar-user {
            background: white;
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 20px;
            border-left: 4px solid #2a5298;
        }
        @media (max-width: 992px) { .sidebar { transform: translateX(-100%); } .sidebar.active { transform: translateX(0); } .main-content { margin-left: 0; } .menu-toggle { display: block; position: fixed; top: 15px; left: 15px; z-index: 1100; background: #2a5298; color: white; border: none; padding: 8px 12px; border-radius: 8px; cursor: pointer; } }
        @media (min-width: 993px) { .menu-toggle { display: none; } }
    </style>
</head>
<body>
<button class="menu-toggle" onclick="document.querySelector('.sidebar').classList.toggle('active')"><i class="fas fa-bars"></i></button>
<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-boxes fa-2x"></i>
        <h3>Stock Pro</h3>
        <small>Compte: <?= ucfirst($user['role']) ?></small>
    </div>
    <ul class="nav-menu">
        <li class="nav-item"><a href="?action=dashboard" class="nav-link <?= $activeTab == 'dashboard' ? 'active' : '' ?>"><i class="fas fa-chart-line"></i> Dashboard</a></li>
        <li class="nav-item"><a href="?action=stocks" class="nav-link <?= $activeTab == 'stocks' ? 'active' : '' ?>"><i class="fas fa-warehouse"></i> Voir les stocks</a></li>
        <li class="nav-item"><a href="?action=produits" class="nav-link <?= $activeTab == 'produits' ? 'active' : '' ?>"><i class="fas fa-box"></i> Voir les produits</a></li>
        <li class="nav-item"><a href="?action=logout" class="nav-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
    </ul>
</div>
<div class="main-content">
    <div class="top-bar-user">
        <h4 class="mb-0"><i class="fas fa-store me-2"></i> <?= $_SESSION['user']['username'] ?? 'Dashboard' ?></h4>
        <small>Bienvenue - <?= date('d/m/Y H:i') ?></small>
    </div>
    <?php echo $content; ?>
</div>
</body>
</html>