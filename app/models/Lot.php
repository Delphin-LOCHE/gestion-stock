<?php
// app/models/Lot.php

require_once __DIR__ . '/../../core/Database.php';

class Lot {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function ajouterLot($data) {
        $sql = "INSERT INTO lots (produit_id, site_id, quantite, date_expiration, date_entree, quantite_originale) 
                VALUES (:produit_id, :site_id, :quantite, :date_expiration, :date_entree, :quantite_originale)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':produit_id' => $data['produit_id'],
            ':site_id' => $data['site_id'],
            ':quantite' => $data['quantite'],
            ':date_expiration' => $data['date_expiration'],
            ':date_entree' => $data['date_entree'] ?? date('Y-m-d'),
            ':quantite_originale' => $data['quantite']
        ]);
    }
    
    public function getLotsParProduit($produit_id, $site_id) {
        $stmt = $this->db->prepare("SELECT * FROM lots 
                                   WHERE produit_id = :produit_id AND site_id = :site_id AND quantite > 0 
                                   ORDER BY date_expiration ASC");
        $stmt->execute([':produit_id' => $produit_id, ':site_id' => $site_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getLotsExpirantBientot($site_id, $jours = 30) {
        $stmt = $this->db->prepare("SELECT l.*, p.nom as produit_nom 
                                   FROM lots l 
                                   JOIN produits p ON l.produit_id = p.id 
                                   WHERE l.site_id = :site_id AND l.quantite > 0 
                                   AND l.date_expiration BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL :jours DAY)
                                   ORDER BY l.date_expiration ASC");
        $stmt->bindValue(':site_id', $site_id, PDO::PARAM_INT);
        $stmt->bindValue(':jours', $jours, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getLotsExpires($site_id) {
        $stmt = $this->db->prepare("SELECT l.*, p.nom as produit_nom 
                                   FROM lots l 
                                   JOIN produits p ON l.produit_id = p.id 
                                   WHERE l.site_id = :site_id AND l.quantite > 0 
                                   AND l.date_expiration < CURDATE()
                                   ORDER BY l.date_expiration ASC");
        $stmt->execute([':site_id' => $site_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function sortirStock($produit_id, $site_id, $quantite, $motif = null) {
        $lots = $this->getLotsParProduit($produit_id, $site_id);
        $quantite_restante = $quantite;
        $sorties = [];
        
        foreach($lots as $lot) {
            if($quantite_restante <= 0) break;
            
            $quantite_sortie = min($lot['quantite'], $quantite_restante);
            $quantite_restante -= $quantite_sortie;
            
            // Mettre à jour le lot
            $new_quantite = $lot['quantite'] - $quantite_sortie;
            $stmt = $this->db->prepare("UPDATE lots SET quantite = :quantite WHERE id = :id");
            $stmt->execute([':quantite' => $new_quantite, ':id' => $lot['id']]);
            
            $sorties[] = [
                'lot_id' => $lot['id'],
                'quantite' => $quantite_sortie,
                'date_expiration' => $lot['date_expiration']
            ];
        }
        
        return $sorties;
    }
    
    public function entrerStock($produit_id, $site_id, $quantite, $date_expiration, $motif = null) {
        // Créer un nouveau lot
        return $this->ajouterLot([
            'produit_id' => $produit_id,
            'site_id' => $site_id,
            'quantite' => $quantite,
            'date_expiration' => $date_expiration,
            'date_entree' => date('Y-m-d')
        ]);
    }
    
    public function getTotalStockParProduit($produit_id, $site_id) {
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(quantite), 0) as total FROM lots 
                                   WHERE produit_id = :produit_id AND site_id = :site_id AND quantite > 0");
        $stmt->execute([':produit_id' => $produit_id, ':site_id' => $site_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
    
    public function getAlertesExpirationParSite($site_id) {
        $lotsExpirant = $this->getLotsExpirantBientot($site_id, 30);
        $lotsExpires = $this->getLotsExpires($site_id);
        
        $alertes = [];
        foreach($lotsExpirant as $lot) {
            $jours_restants = (new DateTime($lot['date_expiration']))->diff(new DateTime())->days;
            $alertes[] = [
                'type' => 'expiration_proche',
                'produit' => $lot['produit_nom'],
                'lot_id' => $lot['id'],
                'quantite' => $lot['quantite'],
                'date_expiration' => $lot['date_expiration'],
                'jours_restants' => $jours_restants,
                'message' => "⚠️ {$lot['produit_nom']} : {$lot['quantite']} unité(s) expirent dans {$jours_restants} jours"
            ];
        }
        
        foreach($lotsExpires as $lot) {
            $alertes[] = [
                'type' => 'expire',
                'produit' => $lot['produit_nom'],
                'lot_id' => $lot['id'],
                'quantite' => $lot['quantite'],
                'date_expiration' => $lot['date_expiration'],
                'message' => "❌ {$lot['produit_nom']} : {$lot['quantite']} unité(s) EXPIRÉES depuis le " . date('d/m/Y', strtotime($lot['date_expiration']))
            ];
        }
        
        return $alertes;
    }
}
?>