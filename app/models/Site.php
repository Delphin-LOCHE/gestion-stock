<?php
// app/models/Site.php

require_once __DIR__ . '/../../core/Database.php';

class Site {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM sites ORDER BY nom");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM sites WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getSitesActifs() {
        $stmt = $this->db->query("SELECT * FROM sites WHERE est_actif = 1 ORDER BY nom");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function ajouter($data) {
        $stmt = $this->db->prepare("INSERT INTO sites (nom, ville, adresse, telephone, email, responsable) 
                                   VALUES (:nom, :ville, :adresse, :telephone, :email, :responsable)");
        return $stmt->execute([
            ':nom' => $data['nom'],
            ':ville' => $data['ville'],
            ':adresse' => $data['adresse'] ?? null,
            ':telephone' => $data['telephone'] ?? null,
            ':email' => $data['email'] ?? null,
            ':responsable' => $data['responsable'] ?? null
        ]);
    }
    
    public function modifier($data) {
        $stmt = $this->db->prepare("UPDATE sites SET nom = :nom, ville = :ville, adresse = :adresse, 
                                   telephone = :telephone, email = :email, responsable = :responsable, 
                                   est_actif = :est_actif WHERE id = :id");
        return $stmt->execute([
            ':id' => $data['id'],
            ':nom' => $data['nom'],
            ':ville' => $data['ville'],
            ':adresse' => $data['adresse'] ?? null,
            ':telephone' => $data['telephone'] ?? null,
            ':email' => $data['email'] ?? null,
            ':responsable' => $data['responsable'] ?? null,
            ':est_actif' => $data['est_actif'] ?? 1
        ]);
    }
    
    public function supprimer($id) {
        $stmt = $this->db->prepare("DELETE FROM sites WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
    
    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM sites");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
}
?>