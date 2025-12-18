<?php

require_once "models/Pelamar.php";
require_once "models/User.php";

class LihatPelamarController {

    public function __construct($conn) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // simpan koneksi agar bisa dipakai semua method
        $GLOBALS['db'] = $conn;
    }

    private function pelamarModel() {
        return new Pelamar($GLOBALS['db']);
    }

    private function userModel() {
        return new User($GLOBALS['db']);
    }

    private function redirect($url)
    {
        header("Location: index.php?page=$url");
        exit;
    }

    private function tampilPelamar($viewPath, $data = []) {
        extract($data);
        include $viewPath;
    }

    private function getCompanyData($id_perusahaan) {
        $stmt = $GLOBALS['db']->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $id_perusahaan);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    
    public function index() {
        $id_perusahaan = $_SESSION['user_id'];

        $company = $this->userModel()->getById($id_perusahaan);
        if (!$company) {
            $company = $this->getCompanyData($id_perusahaan);
        }

        $pelamar = $this->pelamarModel()->getAllPelamar($id_perusahaan);

        $this->tampilPelamar("views/pelamar/data.php", [
            'company' => $company,
            'pelamar' => $pelamar
        ]);
    }

    public function detail() {
        if (!isset($_GET['id'])) {
            $this->redirect('company-pelamar');
        }

        $id = $_GET['id'];
        $id_perusahaan = $_SESSION['user_id'];

        $company = $this->userModel()->getById($id_perusahaan);
        if (!$company) {
            $company = $this->getCompanyData($id_perusahaan);
        }

        $pelamar = $this->pelamarModel()->getPelamarById($id);

        if (!$pelamar) {
            $_SESSION['error'] = "Pelamar tidak ditemukan";
            $this->redirect('company-pelamar');
        }

        $this->tampilPelamar("views/pelamar/detail.php", [
            'company' => $company,
            'pelamar' => $pelamar
        ]);
    }
}
