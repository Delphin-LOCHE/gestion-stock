<?php
// app/models/Produit.php

require_once __DIR__ . '/../../core/Database.php';

class Produit {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM produits ORDER BY nom");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getBySite($site_id) {
        $stmt = $this->db->prepare("SELECT * FROM produits WHERE site_id = :site_id ORDER BY nom");
        $stmt->execute([':site_id' => $site_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM produits WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getTotalStock() {
        $stmt = $this->db->query("SELECT COALESCE(SUM(quantite), 0) as total FROM produits");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
    
    public function getTotalStockBySite($site_id) {
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(quantite), 0) as total FROM produits WHERE site_id = :site_id");
        $stmt->execute([':site_id' => $site_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
    
    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM produits");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
    
    public function countBySite($site_id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM produits WHERE site_id = :site_id");
        $stmt->execute([':site_id' => $site_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
    
    public function ajouter($data) {
        $sql = "INSERT INTO produits (nom, description, categorie, prix, quantite, stock_minimum, est_perissable, date_expiration, site_id) 
                VALUES (:nom, :description, :categorie, :prix, :quantite, :stock_minimum, :est_perissable, :date_expiration, :site_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nom' => $data['nom'],
            ':description' => $data['description'] ?? '',
            ':categorie' => $data['categorie'] ?? 'Autre',
            ':prix' => $data['prix'] ?? 0,
            ':quantite' => $data['quantite'] ?? 0,
            ':stock_minimum' => $data['stock_minimum'] ?? 5,
            ':est_perissable' => $data['est_perissable'] ?? 0,
            ':date_expiration' => ($data['est_perissable'] ?? 0) ? ($data['date_expiration'] ?? null) : null,
            ':site_id' => $data['site_id'] ?? 1
        ]);
    }
    
    public function modifier($data) {
        $sql = "UPDATE produits SET 
                nom = :nom, 
                description = :description, 
                categorie = :categorie, 
                prix = :prix, 
                quantite = :quantite,
                stock_minimum = :stock_minimum,
                est_perissable = :est_perissable, 
                date_expiration = :date_expiration,
                site_id = :site_id
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $data['id'],
            ':nom' => $data['nom'],
            ':description' => $data['description'] ?? '',
            ':categorie' => $data['categorie'] ?? 'Autre',
            ':prix' => $data['prix'] ?? 0,
            ':quantite' => $data['quantite'] ?? 0,
            ':stock_minimum' => $data['stock_minimum'] ?? 5,
            ':est_perissable' => $data['est_perissable'] ?? 0,
            ':date_expiration' => ($data['est_perissable'] ?? 0) ? ($data['date_expiration'] ?? null) : null,
            ':site_id' => $data['site_id'] ?? 1
        ]);
    }
    
    public function supprimer($id) {
        $stmt = $this->db->prepare("DELETE FROM produits WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
    
    public function augmenterStock($id, $quantite, $motif = null) {
        $produit = $this->getById($id);
        $quantite_avant = $produit['quantite'];
        $quantite_apres = $quantite_avant + $quantite;
        
        $stmt = $this->db->prepare("UPDATE produits SET quantite = quantite + :quantite WHERE id = :id");
        $stmt->execute([':quantite' => $quantite, ':id' => $id]);
        
        return ['quantite_avant' => $quantite_avant, 'quantite_apres' => $quantite_apres];
    }
    
    public function diminuerStock($id, $quantite, $motif = null) {
        $produit = $this->getById($id);
        $quantite_avant = $produit['quantite'];
        $quantite_apres = $quantite_avant - $quantite;
        
        $stmt = $this->db->prepare("UPDATE produits SET quantite = quantite - :quantite WHERE id = :id AND quantite >= :quantite");
        $stmt->execute([':quantite' => $quantite, ':id' => $id]);
        
        return ['quantite_avant' => $quantite_avant, 'quantite_apres' => $quantite_apres];
    }
    
    public function getProduitsAlerteStock() {
        $stmt = $this->db->query("SELECT * FROM produits WHERE quantite <= stock_minimum ORDER BY (quantite / stock_minimum) ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getProduitsExpirantBientot($jours = 30) {
        $stmt = $this->db->prepare("SELECT * FROM produits WHERE est_perissable = 1 AND date_expiration IS NOT NULL 
                                   AND date_expiration BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL :jours DAY)
                                   ORDER BY date_expiration ASC");
        $stmt->bindValue(':jours', $jours, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function beginTransaction() {
        return $this->db->beginTransaction();
    }
    
    public function commit() {
        return $this->db->commit();
    }
    
    public function rollback() {
        return $this->db->rollBack();
    }
}
?>