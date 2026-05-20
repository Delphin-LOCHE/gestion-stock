<?php
// app/controllers/ProduitController.php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Produit.php';

class ProduitController extends Controller {
    private $produitModel;
    
    public function __construct() {
        $this->produitModel = new Produit();
    }
    
    public function index() {
        $produits = $this->produitModel->getAll();
        require_once __DIR__ . '/../views/produits/index.php';
    }
}
?>