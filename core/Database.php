<?php


class Database {
    private static $instance = null;
    private $conn;
    
    private function __construct() {
        try {
            $this->conn = new PDO('mysql:host=localhost;dbname=gestion_stock;charset=utf8', 'root', '');
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if(self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->conn;
    }
    
    public static function initTables() {
        $db = self::getInstance();
        
        // Table produits avec catégorie et expiration
        $db->exec("CREATE TABLE IF NOT EXISTS produits (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nom VARCHAR(100) NOT NULL,
            description TEXT,
            categorie VARCHAR(50) DEFAULT 'Autre',
            prix DECIMAL(10,2),
            quantite INT DEFAULT 0,
            stock_minimum INT DEFAULT 5,
            est_perissable BOOLEAN DEFAULT 0,
            date_expiration DATE NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )");
        
        // Table mouvements_stock améliorée
        $db->exec("CREATE TABLE IF NOT EXISTS mouvements_stock (
            id INT AUTO_INCREMENT PRIMARY KEY,
            produit_id INT NOT NULL,
            type ENUM('entree', 'sortie') NOT NULL,
            quantite INT NOT NULL,
            quantite_avant INT NOT NULL,
            quantite_apres INT NOT NULL,
            motif VARCHAR(255),
            date_operation DATETIME NOT NULL,
            utilisateur VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
        )");
        
        // Insertion des catégories par défaut
        $stmt = $db->query("SELECT COUNT(*) as count FROM produits");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if($result['count'] == 0) {
            $db->exec("INSERT INTO produits (nom, description, categorie, prix, quantite, est_perissable) VALUES 
                ('Pomme', 'Pomme rouge', 'Alimentaire', 2.50, 10, 1),
                ('Paracétamol 500mg', 'Médicament antidouleur', 'Pharmaceutique', 5.90, 3, 1),
                ('Smartphone XYZ', 'Téléphone dernière génération', 'Électronique', 299.99, 8, 0)");
        }
    }
}
?>