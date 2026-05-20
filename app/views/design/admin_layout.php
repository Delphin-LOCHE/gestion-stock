<?php
// app/views/design/admin_layout.php
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Gestion de Stock</title>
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
            background: linear-gradient(180deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            color: white;
            z-index: 1000;
            overflow-y: auto;
        }
        .sidebar-header { padding: 30px 25px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header h2 { font-size: 1.4rem; background: linear-gradient(135deg, #fff, #a8c0ff); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .nav-menu { list-style: none; padding: 0 15px; margin-top: 20px; }
        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 18px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            border-radius: 12px;
            gap: 12px;
            transition: all 0.3s;
        }
        .nav-link:hover { background: rgba(255,255,255,0.15); transform: translateX(5px); }
        .nav-link.active { background: linear-gradient(135deg, #667eea, #764ba2); }
        .main-content { margin-left: 280px; padding: 20px 30px; min-height: 100vh; }
        .top-bar {
            background: white;
            border-radius: 15px;
            padding: 15px 25px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        @media (max-width: 992px) { .sidebar { transform: translateX(-100%); } .sidebar.active { transform: translateX(0); } .main-content { margin-left: 0; } .menu-toggle { display: block; position: fixed; top: 15px; left: 15px; z-index: 1100; background: #667eea; color: white; border: none; padding: 10px 15px; border-radius: 10px; cursor: pointer; } }
        @media (min-width: 993px) { .menu-toggle { display: none; } }
    </style>
</head>
<body>
<button class="menu-toggle" onclick="document.querySelector('.sidebar').classList.toggle('active')"><i class="fas fa-bars"></i> Menu</button>
<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-boxes fa-2x"></i>
        <h2>Stock Pro</h2>
        <small><i class="fas fa-shield-alt"></i> <?= ucfirst($user['role']) ?></small>
    </div>
    <ul class="nav-menu">
        <li class="nav-item"><a href="?action=dashboard" class="nav-link <?= $activeTab == 'dashboard' ? 'active' : '' ?>"><i class="fas fa-chart-line"></i> Dashboard</a></li>
        <li class="nav-item"><a href="?action=stocks" class="nav-link <?= $activeTab == 'stocks' ? 'active' : '' ?>"><i class="fas fa-warehouse"></i> Stocks</a></li>
        <li class="nav-item"><a href="?action=produits" class="nav-link <?= $activeTab == 'produits' ? 'active' : '' ?>"><i class="fas fa-box"></i> Produits</a></li>
        <li class="nav-item"><a href="?action=journal" class="nav-link <?= $activeTab == 'journal' ? 'active' : '' ?>"><i class="fas fa-history"></i> Journal</a></li>
        <?php if(isAdmin()): ?>
        <li class="nav-item"><a href="?action=sites" class="nav-link <?= $activeTab == 'sites' ? 'active' : '' ?>"><i class="fas fa-store"></i> Sites</a></li>
        <?php endif; ?>
        <?php if(isSuperAdmin()): ?>
        <li class="nav-item"><a href="?action=users" class="nav-link <?= $activeTab == 'users' ? 'active' : '' ?>"><i class="fas fa-users"></i> Utilisateurs</a></li>
        <?php endif; ?>
        <li class="nav-item"><a href="?action=logout" class="nav-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
    </ul>
</div>
<div class="main-content">
    <div class="top-bar">
        <div>
            <h3 class="mb-0"><i class="fas fa-store me-2"></i> <?= $_SESSION['user']['username'] ?? 'Dashboard' ?></h3>
            <small><?= date('l d F Y H:i') ?></small>
        </div>
        <div class="user-info">
            <span class="badge bg-primary"><?= ucfirst($user['role']) ?></span>
            <span><i class="fas fa-user-circle fa-2x"></i></span>
        </div>
    </div>
    <?php echo $content; ?>
</div>
</body>
</html>