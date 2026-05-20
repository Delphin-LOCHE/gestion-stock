<?php
// public/reset_users.php
require_once __DIR__ . '/../core/Database.php';

$db = Database::getInstance();

// Supprimer l'ancienne table si elle existe
$db->exec("DROP TABLE IF EXISTS users");

// Créer la table users avec toutes les colonnes
$db->exec("CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'admin', 'user') DEFAULT 'user',
    nom VARCHAR(100),
    email VARCHAR(100),
    site_id INT DEFAULT NULL,
    est_actif BOOLEAN DEFAULT 1,
    permissions TEXT,
    last_login DATETIME NULL,
    last_ip VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

echo "✅ Table users créée avec succès<br>";

// Insérer les utilisateurs
// Mot de passe: admin123 (hashé)
$users = [
    ['superadmin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin', 'Super Administrateur', 'superadmin@stock.com', '{"stocks":"all","produits":"all","sites":"all","users":"all","export":true}'],
    ['admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Administrateur', 'admin@stock.com', '{"stocks":"write","produits":"write","sites":"read","users":"read","export":true}'],
    ['user', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'Utilisateur Simple', 'user@stock.com', '{"stocks":"read","produits":"read","sites":"none","users":"none","export":false}']
];

foreach($users as $u) {
    $stmt = $db->prepare("INSERT INTO users (username, password, role, nom, email, permissions) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$u[0], $u[1], $u[2], $u[3], $u[4], $u[5]]);
    echo "✅ Utilisateur {$u[0]} créé avec succès<br>";
}

echo "<hr>";
echo "<h3>✅ Utilisateurs créés avec succès !</h3>";
echo "<table border='1' cellpadding='10' style='border-collapse:collapse'>";
echo "<tr style='background:#667eea;color:white'><th>Compte</th><th>Mot de passe</th><th>Rôle</th></tr>";
echo "<tr><td>superadmin</td><td>admin123</td><td>🔴 Super Admin (Accès total)</td></tr>";
echo "<tr><td>admin</td><td>admin123</td><td>🟠 Admin (Gestion)</td></tr>";
echo "<tr><td>user</td><td>user123</td><td>🟢 Utilisateur (Consultation)</td></tr>";
echo "</table>";
echo "<br><a href='index.php?action=login' class='btn btn-primary' style='background:#667eea;color:white;padding:10px 20px;text-decoration:none;border-radius:10px;display:inline-block'>🔐 Aller à la page de connexion</a>";
?>