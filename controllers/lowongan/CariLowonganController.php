<?php
require_once "models/HRD.php";
require_once "models/Lowongan.php";

class CariLowonganController {

    private $conn;
    public function __construct($db) {
        $this->conn = $db;
    }

    public function index() {

        $hrdModel = new HRD($this->conn);
        $lowonganModel = new Lowongan($this->conn);
        $keyword = $_GET['keyword'] ?? '';

        if (!empty($keyword)) {
            $lowongan = $lowonganModel->search($keyword);
        } else {
            $lowongan = $hrdModel->getAll();
        }

        include "views/lowongan/cari.php";
    }
}
