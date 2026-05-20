<?php
// public/index.php
session_start();

require_once __DIR__ . '/../core/Database.php';
$db = Database::getInstance();

$action = $_GET['action'] ?? 'login';

// ========== LOGIN ==========
if ($action == 'login') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        
        $stmt = $db->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($user && $user['password'] === $password && $user['est_actif'] == 1) {
            $_SESSION['user'] = $user;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['username'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_nom'] = $user['nom'] ?? $user['username'];
            $_SESSION['permissions'] = json_decode($user['permissions'] ?? '{}', true);
            
            header("Location: ?action=dashboard");
            exit;
        } else {
            $error = "Identifiants incorrects";
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Connexion - Gestion Stock</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            body{background:linear-gradient(135deg,#667eea,#764ba2);min-height:100vh;display:flex;align-items:center}
            .login-card{background:#fff;border-radius:20px;max-width:450px;margin:auto;overflow:hidden}
            .login-header{background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;padding:30px;text-align:center}
            .login-body{padding:30px}
            .btn-login{background:linear-gradient(135deg,#667eea,#764ba2);border:none;padding:12px;width:100%;color:#fff;border-radius:10px;font-weight:bold}
            .form-control{border-radius:10px;padding:12px;border:2px solid #e0e0e0}
        </style>
    </head>
    <body>
        <div class="container">
            <div class="login-card">
                <div class="login-header"><i class="fas fa-boxes fa-3x"></i><h2>Gestion Stock</h2><p>Système professionnel</p></div>
                <div class="login-body">
                    <?php if(isset($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>
                    <form method="POST">
                        <div class="mb-3"><input type="text" name="username" class="form-control" placeholder="Nom d'utilisateur" required></div>
                        <div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Mot de passe" required></div>
                        <button type="submit" class="btn-login">Se connecter</button>
                    </form>
                    <hr>
                    <div class="text-center small">
                        <strong>Comptes démo :</strong><br>
                        superadmin / admin123 | admin / admin123 | user / user123
                    </div>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php exit;
}

// ========== LOGOUT ==========
if ($action == 'logout') {
    session_destroy();
    header("Location: ?action=login");
    exit;
}

// ========== DASHBOARD ==========
if ($action == 'dashboard') {
    if(!isset($_SESSION['user'])) { header("Location: ?action=login"); exit; }
    
    // Charger les modèles
    require_once __DIR__ . '/../app/models/Produit.php';
    require_once __DIR__ . '/../app/models/Stock.php';
    require_once __DIR__ . '/../app/models/Site.php';
    
    $produitModel = new Produit();
    $stockModel = new Stock();
    $siteModel = new Site();
    
    // Récupérer les données
    $totalStock = $produitModel->getTotalStock();
    $totalEntrees = $stockModel->getTotalEntreesMois();
    $totalSorties = $stockModel->getTotalSortiesMois();
    $totalProduits = $produitModel->count();
    $produits = $produitModel->getAll();
    $journal = $stockModel->getAllMouvements(100);
    $sites = $siteModel->getAll();
    
    // Alertes
    $alertes = [];
    foreach($produits as $p) {
        if($p['quantite'] <= $p['stock_minimum']) {
            $alertes[] = "Stock critique : {$p['nom']} - Plus que {$p['quantite']} unité(s)";
        }
    }
    
    // Définir l'onglet actif
    $activeTab = 'accueil';
    
    // Inclure le layout
    require_once __DIR__ . '/../app/views/design.php';
    exit;
}

// ========== STOCKS ==========
if ($action == 'stocks') {
    if(!isset($_SESSION['user'])) { header("Location: ?action=login"); exit; }
    
    require_once __DIR__ . '/../app/controllers/StockController.php';
    $controller = new StockController();
    $controller->index();
    exit;
}

// ========== PRODUITS ==========
if ($action == 'produits') {
    if(!isset($_SESSION['user'])) { header("Location: ?action=login"); exit; }
    
    require_once __DIR__ . '/../app/controllers/ProduitController.php';
    $controller = new ProduitController();
    $controller->index();
    exit;
}

// ========== JOURNAL ==========
if ($action == 'journal') {
    if(!isset($_SESSION['user'])) { header("Location: ?action=login"); exit; }
    
    require_once __DIR__ . '/../app/controllers/StockController.php';
    $controller = new StockController();
    $controller->index();
    exit;
}

// ========== SITES ==========
if ($action == 'sites') {
    if(!isset($_SESSION['user'])) { header("Location: ?action=login"); exit; }
    
    require_once __DIR__ . '/../app/controllers/SiteController.php';
    $controller = new SiteController();
    $controller->index();
    exit;
}

// ========== UTILISATEURS ==========
if ($action == 'users') {
    if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'super_admin') { 
        header("Location: ?action=dashboard"); 
        exit; 
    }
    require_once __DIR__ . '/../app/controllers/UserController.php';
    $controller = new UserController();
    $controller->index();
    exit;
}

// ========== EXPORT ==========
if ($action == 'export-mouvements') {
    if(!isset($_SESSION['user'])) { header("Location: ?action=login"); exit; }
    
    require_once __DIR__ . '/../app/models/Stock.php';
    $stockModel = new Stock();
    $data = $stockModel->getAllMouvements(10000);
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="export_stock_' . date('Y-m-d') . '.csv"');
    
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Date', 'Produit', 'Type', 'Quantité', 'Stock Avant', 'Stock Après', 'Motif']);
    foreach($data as $row) {
        fputcsv($out, [$row['date_operation'], $row['produit_nom'], $row['type'], $row['quantite'], $row['quantite_avant'], $row['quantite_apres'], $row['motif'] ?? '']);
    }
    fclose($out);
    exit;
}

// ========== SITE SELECT ==========
if ($action == 'site-select') {
    if(!isset($_SESSION['user'])) { header("Location: ?action=login"); exit; }
    
    if(isset($_POST['site_id'])) {
        $_SESSION['current_site_id'] = $_POST['site_id'];
        $_SESSION['current_site_nom'] = $_POST['site_nom'];
    }
    header("Location: ?action=dashboard");
    exit;
}

// DEFAULT
header("Location: ?action=login");
?>