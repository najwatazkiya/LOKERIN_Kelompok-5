<?php
require_once "models/Lowongan.php";

class TambahLowonganController {

    private $conn;
    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        require_once "views/lowongan/tambah.php";
    }

    public function store() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $company_id = $_SESSION['user_id'];

        $userQuery = $this->conn->prepare("SELECT photo FROM users WHERE id = ?");
        $userQuery->bind_param("i", $company_id);
        $userQuery->execute();
        $user = $userQuery->get_result()->fetch_assoc();

        $logo = $user['photo'] ?? 'assets/uploads/default-logo.jpg';

        $data = [
            'id_perusahaan' => $company_id,
            'posisi'        => $_POST['posisi'],
            'deskripsi'     => $_POST['deskripsi'],
            'kualifikasi'   => $_POST['kualifikasi'],
            'tipe'          => $_POST['tipe'],
            'gaji'          => $_POST['gaji'],
            'lokasi'        => $_POST['lokasi'],
            'kontak'        => $_POST['kontak'],
            'batas'         => $_POST['batas'],
            'logo'          => $logo
        ];

        $lowongan = new Lowongan($this->conn);
        $lowongan->setDataLow($data); 
        $lowongan->create();

        header("Location: index.php?page=daftar-lowongan");
    }

}