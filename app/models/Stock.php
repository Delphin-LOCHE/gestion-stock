<?php
// app/models/Stock.php

require_once __DIR__ . '/../../core/Database.php';

class Stock {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function enregistrerMouvement($data) {
        $sql = "INSERT INTO mouvements_stock (produit_id, type, quantite, quantite_avant, quantite_apres, motif, date_operation, utilisateur, site_id) 
                VALUES (:produit_id, :type, :quantite, :quantite_avant, :quantite_apres, :motif, :date_operation, :utilisateur, :site_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':produit_id' => $data['produit_id'],
            ':type' => $data['type'],
            ':quantite' => $data['quantite'],
            ':quantite_avant' => $data['quantite_avant'],
            ':quantite_apres' => $data['quantite_apres'],
            ':motif' => $data['motif'] ?? null,
            ':date_operation' => $data['date_operation'],
            ':utilisateur' => $data['utilisateur'],
            ':site_id' => $data['site_id'] ?? 1
        ]);
    }
    
    public function getAllMouvements($limit = 100) {
        $sql = "SELECT m.*, p.nom as produit_nom, p.categorie, p.stock_minimum
                FROM mouvements_stock m 
                JOIN produits p ON m.produit_id = p.id 
                ORDER BY m.date_operation DESC 
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getMouvementsBySite($site_id, $limit = 500) {
        $sql = "SELECT m.*, p.nom as produit_nom, p.categorie, p.stock_minimum
                FROM mouvements_stock m 
                JOIN produits p ON m.produit_id = p.id 
                WHERE m.site_id = :site_id
                ORDER BY m.date_operation DESC 
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':site_id', $site_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getTotalEntreesMois() {
        $stmt = $this->db->query("SELECT COALESCE(SUM(quantite), 0) as total 
                                 FROM mouvements_stock 
                                 WHERE type = 'entree' 
                                 AND MONTH(date_operation) = MONTH(CURRENT_DATE()) 
                                 AND YEAR(date_operation) = YEAR(CURRENT_DATE())");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
    
    public function getTotalEntreesMoisBySite($site_id) {
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(quantite), 0) as total 
                                   FROM mouvements_stock 
                                   WHERE site_id = :site_id AND type = 'entree' 
                                   AND MONTH(date_operation) = MONTH(CURRENT_DATE()) 
                                   AND YEAR(date_operation) = YEAR(CURRENT_DATE())");
        $stmt->execute([':site_id' => $site_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
    
    public function getTotalSortiesMois() {
        $stmt = $this->db->query("SELECT COALESCE(SUM(quantite), 0) as total 
                                 FROM mouvements_stock 
                                 WHERE type = 'sortie' 
                                 AND MONTH(date_operation) = MONTH(CURRENT_DATE()) 
                                 AND YEAR(date_operation) = YEAR(CURRENT_DATE())");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
    
    public function getTotalSortiesMoisBySite($site_id) {
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(quantite), 0) as total 
                                   FROM mouvements_stock 
                                   WHERE site_id = :site_id AND type = 'sortie' 
                                   AND MONTH(date_operation) = MONTH(CURRENT_DATE()) 
                                   AND YEAR(date_operation) = YEAR(CURRENT_DATE())");
        $stmt->execute([':site_id' => $site_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
    
 public function getStatsBySite($site_id) {
    $stmt = $this->db->prepare("SELECT COALESCE(SUM(quantite), 0) as total FROM produits WHERE site_id = :site_id");
    $stmt->execute([':site_id' => $site_id]);
    $totalStock = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $this->db->prepare("SELECT COALESCE(SUM(quantite), 0) as total 
                               FROM mouvements_stock 
                               WHERE site_id = :site_id AND type = 'entree' 
                               AND MONTH(date_operation) = MONTH(CURRENT_DATE()) 
                               AND YEAR(date_operation) = YEAR(CURRENT_DATE())");
    $stmt->execute([':site_id' => $site_id]);
    $entrees = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $this->db->prepare("SELECT COALESCE(SUM(quantite), 0) as total 
                               FROM mouvements_stock 
                               WHERE site_id = :site_id AND type = 'sortie' 
                               AND MONTH(date_operation) = MONTH(CURRENT_DATE()) 
                               AND YEAR(date_operation) = YEAR(CURRENT_DATE())");
    $stmt->execute([':site_id' => $site_id]);
    $sorties = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    return [
        'total_stock' => $totalStock,
        'entrees' => $entrees,
        'sorties' => $sorties
    ];
}
    public function getMouvementsParProduit($produit_id, $limit = 50) {
        $stmt = $this->db->prepare("SELECT * FROM mouvements_stock WHERE produit_id = :produit_id ORDER BY date_operation DESC LIMIT :limit");
        $stmt->bindValue(':produit_id', $produit_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>