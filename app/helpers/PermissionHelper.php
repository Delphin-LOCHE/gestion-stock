<?php
// app/helpers/PermissionHelper.php

class PermissionHelper {
    
    public static function hasPermission($permission) {
        if(!isset($_SESSION['user'])) return false;
        
        $user = $_SESSION['user'];
        
        // Super admin a tous les droits
        if($user['role'] == 'super_admin') return true;
        
        // Admin a tous les droits sauf gestion utilisateurs
        if($user['role'] == 'admin') {
            $adminPermissions = [
                'can_view_stock', 'can_edit_stock', 'can_view_products', 
                'can_edit_products', 'can_view_sites', 'can_export'
            ];
            return in_array($permission, $adminPermissions);
        }
        
        // Utilisateur normal - vérifier ses permissions spécifiques
        $permissions = json_decode($user['permissions'] ?? '{}', true);
        return isset($permissions[$permission]) && $permissions[$permission] === true;
    }
    
    public static function checkAccess($permission) {
        if(!self::hasPermission($permission)) {
            $_SESSION['message'] = "⛔ Accès refusé ! Vous n'avez pas la permission d'accéder à cette page.";
            $_SESSION['message_type'] = "danger";
            header("Location: ?action=dashboard");
            exit;
        }
    }
    
    public static function getUserSiteId() {
        if(!isset($_SESSION['user'])) return null;
        
        $user = $_SESSION['user'];
        
        // Super admin et admin voient tous les sites
        if(in_array($user['role'], ['super_admin', 'admin'])) {
            return null;
        }
        
        // Utilisateur normal ne voit que son site
        return $user['site_id'] ?? 1;
    }
    
    public static function getUserSiteName() {
        if(!isset($_SESSION['user'])) return null;
        
        $user = $_SESSION['user'];
        
        if($user['role'] == 'super_admin') return "Tous les sites";
        if($user['role'] == 'admin') return "Tous les sites";
        
        if(isset($user['site_nom'])) return $user['site_nom'];
        
        return "Votre site";
    }
}
?>