<?php
// public/check_users.php
require_once __DIR__ . '/../core/Database.php';

$db = Database::getInstance();

// Créer la table si elle n'existe pas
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

// Insérer avec mots de passe en clair (pour test)
$db->exec("INSERT INTO users (username, password, role, nom, email) VALUES 
    ('superadmin', 'admin123', 'super_admin', 'Super Administrateur', 'superadmin@stock.com'),
    ('admin', 'admin123', 'admin', 'Administrateur', 'admin@stock.com'),
    ('user', 'user123', 'user', 'Utilisateur Simple', 'user@stock.com')");

echo "✅ Utilisateurs créés avec succès !<br><br>";
echo "<strong>Comptes :</strong><br>";
echo "- superadmin / admin123 (Super Admin)<br>";
echo "- admin / admin123 (Admin)<br>";
echo "- user / user123 (Utilisateur)<br><br>";
echo "<a href='index.php?action=login'>Aller à la page de connexion</a>";
?>