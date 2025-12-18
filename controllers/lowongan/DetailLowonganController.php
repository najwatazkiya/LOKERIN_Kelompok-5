<?php
require_once "models/HRD.php";

class DetailLowonganController {

    private $conn;
    public function __construct($db) {
        $this->conn = $db;
    }

    public function index() {
        $model = new HRD($this->conn);
        $data = $model->getById($_GET['id']);

        include "views/lowongan/detail_plm.php";
    }

    public function detail() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $company_id = $_SESSION['user_id'];
        
        $model = new HRD($this->conn);
        $data = $model->getById($_GET['id']);

        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $company_id);
        $stmt->execute();
        $company = $stmt->get_result()->fetch_assoc();

        include "views/lowongan/detail_prs.php";
    }

    
}
