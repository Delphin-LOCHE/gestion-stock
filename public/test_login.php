<?php
// public/test_login.php
session_start();
require_once __DIR__ . '/../core/Database.php';

$db = Database::getInstance();

// Créer la table users si elle n'existe pas
$db->exec("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'admin', 'user') DEFAULT 'user',
    nom VARCHAR(100),
    email VARCHAR(100),
    est_actif BOOLEAN DEFAULT 1,
    permissions TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Supprimer les anciens et réinsérer
$db->exec("DELETE FROM users");

// Insérer utilisateurs avec mots de passe clairs (sans hash pour test)
$db->exec("INSERT INTO users (username, password, role, nom, email) VALUES 
    ('superadmin', 'admin123', 'super_admin', 'Super Administrateur', 'superadmin@stock.com'),
    ('admin', 'admin123', 'admin', 'Administrateur', 'admin@stock.com'),
    ('user', 'user123', 'user', 'Utilisateur Simple', 'user@stock.com')");

echo "✅ Utilisateurs créés !<br>";

// Vérifier les utilisateurs
$stmt = $db->query("SELECT * FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h3>Liste des utilisateurs :</h3>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Username</th><th>Password</th><th>Rôle</th></tr>";
foreach($users as $u) {
    echo "<tr>";
    echo "<td>{$u['id']}</td>";
    echo "<td>{$u['username']}</td>";
    echo "<td>{$u['password']}</td>";
    echo "<td>{$u['role']}</td>";
    echo "</tr>";
}
echo "</table>";

echo "<hr>";
echo "<h3>Test de connexion :</h3>";

// Tester la connexion
$testUser = 'superadmin';
$testPass = 'admin123';

$stmt = $db->prepare("SELECT * FROM users WHERE username = :username");
$stmt->execute([':username' => $testUser]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user) {
    if($user['password'] === $testPass) {
        echo "✅ Connexion réussie avec {$testUser} / {$testPass}<br>";
        $_SESSION['test_user'] = $user;
        echo "<a href='index.php?action=test_dashboard' class='btn btn-success'>Aller au dashboard test</a>";
    } else {
        echo "❌ Mot de passe incorrect pour {$testUser}<br>";
    }
} else {
    echo "❌ Utilisateur {$testUser} non trouvé<br>";
}
?>

<br><br>
<a href="index.php?action=login">Aller à la page de connexion</a>