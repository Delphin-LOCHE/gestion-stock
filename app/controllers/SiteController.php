<?php
// app/controllers/SiteController.php - Version simplifiée

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Site.php';
require_once __DIR__ . '/../models/Stock.php';

class SiteController extends Controller {
    private $siteModel;
    private $stockModel;
    
    public function __construct() {
        $this->siteModel = new Site();
        $this->stockModel = new Stock();
    }
    
    public function index() {
        $sites = $this->siteModel->getAll();
        $stats = [];
        foreach($sites as $site) {
            $stats[$site['id']] = $this->stockModel->getStatsBySite($site['id']);
        }
        
        // Inclure directement la vue
        $viewPath = __DIR__ . '/../views/sites/index.php';
        if(file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            echo "Le fichier vue n'existe pas : " . $viewPath;
            echo "<br>Créez le fichier app/views/sites/index.php";
        }
    }
    
    public function add() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->siteModel->ajouter($_POST);
            $_SESSION['message'] = $result ? "Site ajouté avec succès !" : "Erreur lors de l'ajout";
            $_SESSION['message_type'] = $result ? "success" : "danger";
            header("Location: ?action=sites");
            exit;
        }
    }
    
    public function update() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->siteModel->modifier($_POST);
            $_SESSION['message'] = $result ? "Site modifié avec succès !" : "Erreur lors de la modification";
            $_SESSION['message_type'] = $result ? "success" : "danger";
            header("Location: ?action=sites");
            exit;
        }
    }
    
    public function delete() {
        if(isset($_GET['id'])) {
            $result = $this->siteModel->supprimer($_GET['id']);
            $_SESSION['message'] = $result ? "Site supprimé avec succès !" : "Erreur lors de la suppression";
            $_SESSION['message_type'] = $result ? "success" : "danger";
        }
        header("Location: ?action=sites");
        exit;
    }
    
    public function select() {
        if(isset($_POST['site_id'])) {
            $_SESSION['current_site_id'] = $_POST['site_id'];
            $_SESSION['current_site_nom'] = $_POST['site_nom'];
            $_SESSION['message'] = "Vous travaillez maintenant sur : " . $_POST['site_nom'];
            $_SESSION['message_type'] = "info";
        }
        header("Location: ?action=accueil");
        exit;
    }
}
?>