<?php
require_once "models/HRD.php";

    class DaftarLowonganController {
        private $conn;

        public function __construct($db) {
            $this->conn = $db;
        }
        
    public function index(){
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $company_id = $_SESSION['user_id'];
        $model = new HRD($this->conn);
        $lowongan = $model->getByCompany($company_id);

        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $company_id);
        $stmt->execute();
        $company = $stmt->get_result()->fetch_assoc();

        include "views/lowongan/daftar.php";
    }

    public function daftar() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $company_id = $_SESSION['user_id'];

        $model = new HRD($this->conn);
        $lowongan = $model->getByCompany($company_id);

        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $company_id);
        $stmt->execute();
        $company = $stmt->get_result()->fetch_assoc();

        include "views/lowongan/daftar.php";
    }

}