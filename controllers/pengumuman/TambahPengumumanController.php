<?php

require_once "models/Pengumuman.php";
require_once "models/User.php";

class TambahPengumumanController {

    public function __construct($conn) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $GLOBALS['db'] = $conn;
    }

    private function pengumumanModel() {
        return new Pengumuman($GLOBALS['db']);
    }

    private function userModel() {
        return new User($GLOBALS['db']);
    }


    private function checkHRDRole() {
        if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'perusahaan') {
            die("Error: hanya HRD perusahaan yang bisa mengakses halaman ini");
        }
    }

    private function redirect($page) {
        header("Location: index.php?page=$page");
        exit;
    }

    private function tampilPengumuman($viewPath, $data = []) {
        extract($data);
        include $viewPath;
    }

    private function validateInput($judul, $isi) {
        if (empty($judul) || empty($isi)) {
            die("Error: Judul dan isi pengumuman harus diisi!");
        }
        return true;
    }

    // halaman form tambah
    public function create() {
        $this->checkHRDRole();

        $id_perusahaan = $_SESSION['user_id'];
        $company = $this->userModel()->getById($id_perusahaan);

        $this->tampilPengumuman("views/pengumumamn/tambah.php", [
            'company' => $company
        ]);
    }

    // simpan pengumuman
    public function store() {
        $this->checkHRDRole();

        $id_perusahaan = $_SESSION['user_id'];
        $judul = $_POST['judul'] ?? '';
        $isi   = $_POST['isi'] ?? '';

        $this->validateInput($judul, $isi);

        $sukses = $this->pengumumanModel()->create($id_perusahaan, $judul, $isi);

        if ($sukses) {
            $_SESSION['success'] = "Pengumuman berhasil ditambahkan!";
            $this->redirect('company-pengumuman');
        } else {
            $_SESSION['error'] = "Gagal menyimpan pengumuman!";
            $this->redirect('tambah-pengumuman');
        }
    }
}
