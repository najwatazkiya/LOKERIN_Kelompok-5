<?php
require_once "models/Lamaran.php";

class RiwayatLamaranController {

    private $conn;

    public function __construct($db = null) {
        $this->conn = $db;
    }

    public function index() {
        if (!isset($_SESSION)) session_start();

        $userId = $_SESSION['user_id'] ?? null;

        $lamaranModel = new Lamaran($this->conn);
        $data = $lamaranModel->getRiwayatByUser($userId);

        if (!is_array($data)) {
            $data = [];
        }

        include "views/lamaran/riwayat.php";
    }
}
