<?php
// app/controllers/StockController.php

require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../models/Produit.php';
require_once __DIR__ . '/../models/Stock.php';

class StockController {
    private $produitModel;
    private $stockModel;
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
        $this->produitModel = new Produit();
        $this->stockModel = new Stock();
    }
    
    public function index() {
        // Récupérer les statistiques
        $totalStock = $this->produitModel->getTotalStock();
        $totalEntrees = $this->stockModel->getTotalEntreesMois();
        $totalSorties = $this->stockModel->getTotalSortiesMois();
        $totalProduits = $this->produitModel->count();
        
        // Récupérer tous les produits
        $produits = $this->produitModel->getAll();
        
        // Récupérer le journal des mouvements
        $journal = $this->stockModel->getAllMouvements();
        
        // Vérifier les alertes de stock
        $alertes = [];
        foreach($produits as $produit) {
            if($produit['quantite'] <= 5) {
                $alertes[] = "Stock critique : {$produit['nom']} - Plus que {$produit['quantite']} unité(s)";
            }
        }
        
        // Inclure la vue
        $viewPath = __DIR__ . '/../views/stocks/index.php';
        if(file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            echo "Le fichier vue n'existe pas : " . $viewPath;
            echo "<br>Créez le fichier: app/views/stocks/index.php";
        }
    }
    
    public function enregistrerMouvement() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $produit_id = $_POST['produit_id'] ?? null;
            $type = $_POST['type'] ?? null;
            $quantite = $_POST['quantite'] ?? null;
            $date = $_POST['date'] ?? date('Y-m-d');
            
            $errors = [];
            
            if(!$produit_id) $errors[] = "Veuillez sélectionner un produit";
            if(!$type || !in_array($type, ['entree', 'sortie'])) $errors[] = "Type d'opération invalide";
            if(!$quantite || $quantite <= 0) $errors[] = "La quantité doit être supérieure à 0";
            
            if($type === 'sortie') {
                $produit = $this->produitModel->getById($produit_id);
                if(!$produit) $errors[] = "Produit non trouvé";
                elseif($produit['quantite'] < $quantite) $errors[] = "Stock insuffisant ! Stock actuel : {$produit['quantite']}";
            }
            
            if(empty($errors)) {
                try {
                    $this->db->beginTransaction();
                    
                    if($type === 'entree') {
                        $this->produitModel->augmenterStock($produit_id, $quantite);
                    } else {
                        $this->produitModel->diminuerStock($produit_id, $quantite);
                    }
                    
                    $date_operation = $date . ' ' . date('H:i:s');
                    $this->stockModel->enregistrerMouvement([
                        'produit_id' => $produit_id,
                        'type' => $type,
                        'quantite' => $quantite,
                        'date_operation' => $date_operation,
                        'utilisateur' => 'Admin'
                    ]);
                    
                    $this->db->commit();
                    $_SESSION['message'] = "Mouvement enregistré avec succès !";
                    $_SESSION['message_type'] = "success";
                    
                } catch(Exception $e) {
                    $this->db->rollBack();
                    $_SESSION['message'] = "Erreur : " . $e->getMessage();
                    $_SESSION['message_type'] = "danger";
                }
            } else {
                $_SESSION['message'] = implode("<br>", $errors);
                $_SESSION['message_type'] = "danger";
            }
        }
        
        header("Location: ?action=stocks");
        exit();
    }
    
    public function exportJournal() {
        $mouvements = $this->stockModel->getAllMouvements(10000);
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="journal_stock_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Date', 'Produit', 'Type', 'Quantité', 'Utilisateur', 'ID']);
        
        foreach($mouvements as $mvt) {
            fputcsv($output, [
                $mvt['date_operation'],
                $mvt['produit_nom'],
                $mvt['type'] === 'entree' ? 'Entrée' : 'Sortie',
                $mvt['quantite'],
                $mvt['utilisateur'] ?? 'Admin',
                '#' . $mvt['id']
            ]);
        }
        
        fclose($output);
        exit();
    }
}
?>app/views/stocks/index.php