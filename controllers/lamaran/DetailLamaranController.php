<?php
require_once "models/Lamaran.php";
require_once "models/HRD.php";

class DetailLamaranController {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function detail() {
        if (!isset($_SESSION)) session_start();

        $id = $_GET['id'];

        $lamaranModel = new Lamaran($this->conn);
        $data = $lamaranModel->getById($id); 

        $lowonganModel = new HRD($this->conn);
        $low = $lowonganModel->getById($data['id_lowongan']);

        if ($_SESSION['role'] == "pelamar") {
            include "views/lamaran/detail.php";
        } else if ($_SESSION['role'] == "hrd") {
            include "views/pelamar/data.php";
        } else {
            echo "Role tidak dikenali!";
        }
    }
}
