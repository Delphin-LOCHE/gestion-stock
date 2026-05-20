<?php
// app/models/User.php
require_once __DIR__ . '/../../core/Database.php';

class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function authenticate($username, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username AND est_actif = 1");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($user && password_verify($password, $user['password'])) {
            // Décoder les permissions
            $user['permissions'] = json_decode($user['permissions'] ?? '{}', true);
            return $user;
        }
        return false;
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if($user) {
            $user['permissions'] = json_decode($user['permissions'] ?? '{}', true);
        }
        return $user;
    }
    
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM users ORDER BY created_at DESC");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach($users as &$user) {
            $user['permissions'] = json_decode($user['permissions'] ?? '{}', true);
        }
        return $users;
    }
    
    public function updatePermissions($userId, $permissions) {
        $stmt = $this->db->prepare("UPDATE users SET permissions = :permissions WHERE id = :id");
        return $stmt->execute([
            ':permissions' => json_encode($permissions),
            ':id' => $userId
        ]);
    }
    
    public function updateLastLogin($userId, $ip) {
        $stmt = $this->db->prepare("UPDATE users SET last_login = NOW(), last_ip = :ip WHERE id = :id");
        return $stmt->execute([':ip' => $ip, ':id' => $userId]);
    }
}
?>