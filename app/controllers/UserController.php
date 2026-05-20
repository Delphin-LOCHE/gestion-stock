<?php
// app/controllers/UserController.php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Site.php';

class UserController extends Controller {
    private $userModel;
    private $siteModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->siteModel = new Site();
    }
    
    public function index() {
        if($_SESSION['user']['role'] != 'super_admin') {
            $_SESSION['message'] = "Accès non autorisé";
            $_SESSION['message_type'] = "danger";
            $this->redirect('?action=dashboard');
        }
        $users = $this->userModel->getAll();
        $sites = $this->siteModel->getAll();
        $this->view('users/index', ['users' => $users, 'sites' => $sites]);
    }
    
    public function add() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->userModel->create($_POST);
            $_SESSION['message'] = $result ? "Utilisateur ajouté avec succès" : "Erreur lors de l'ajout";
            $_SESSION['message_type'] = $result ? "success" : "danger";
            $this->redirect('?action=users');
        }
    }
    
    public function update() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->userModel->update($_POST);
            $_SESSION['message'] = $result ? "Utilisateur modifié avec succès" : "Erreur lors de la modification";
            $_SESSION['message_type'] = $result ? "success" : "danger";
            $this->redirect('?action=users');
        }
    }
    
    public function delete() {
        if(isset($_GET['id']) && $_GET['id'] != $_SESSION['user']['id']) {
            $result = $this->userModel->delete($_GET['id']);
            $_SESSION['message'] = $result ? "Utilisateur supprimé" : "Erreur lors de la suppression";
            $_SESSION['message_type'] = $result ? "success" : "danger";
        } else {
            $_SESSION['message'] = "Vous ne pouvez pas supprimer votre propre compte";
            $_SESSION['message_type'] = "danger";
        }
        $this->redirect('?action=users');
    }
    
    public function permissions() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $perms = [
                'stocks_create' => isset($_POST['stocks_create']),
                'stocks_read' => isset($_POST['stocks_read']) ?: true,
                'stocks_update' => isset($_POST['stocks_update']),
                'stocks_delete' => isset($_POST['stocks_delete']),
                'produits_create' => isset($_POST['produits_create']),
                'produits_read' => isset($_POST['produits_read']) ?: true,
                'produits_update' => isset($_POST['produits_update']),
                'produits_delete' => isset($_POST['produits_delete']),
                'sites_read' => isset($_POST['sites_read']),
                'sites_update' => isset($_POST['sites_update']),
                'export' => isset($_POST['export'])
            ];
            $result = $this->userModel->updatePermissions($_POST['user_id'], $perms);
            $_SESSION['message'] = $result ? "Permissions mises à jour" : "Erreur lors de la mise à jour";
            $_SESSION['message_type'] = $result ? "success" : "danger";
            $this->redirect('?action=users');
        }
    }
}
?>