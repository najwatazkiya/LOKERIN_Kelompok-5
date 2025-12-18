<?php
require_once "models/Lamaran.php";
require_once "models/HRD.php";

class AjukanLamaranController {

    private $conn;
    public function __construct($db) {
        $this->conn = $db;
    }

    public function form() {
        $low = (new HRD($this->conn))->getById($_GET['id']);
        include "views/lamaran/tambah.php";
    }

    public function store() {
        if (!isset($_SESSION['user_id'])) {
            die("Error: user belum login");
        }

        $id_user      = $_SESSION['user_id'];
        $id_lowongan  = $_POST['id_lowongan'] ?? null;

        $lowongan = (new HRD($this->conn))->getById($id_lowongan);
        if (!$lowongan) die("Lowongan tidak ditemukan");
        if (strtotime($lowongan['batas']) < time()) die("Lowongan sudah ditutup");

        $lamaran = new Lamaran($this->conn);
        $lamaran->setData([
            "id_user"       => $id_user,
            "id_lowongan"   => $id_lowongan,
            "nama"          => trim($_POST['nama']),
            "ttl"           => trim($_POST['ttl']),
            "jenis_kelamin" => $_POST['jenis_kelamin'],
            "alamat"        => trim($_POST['alamat'])
        ]);

        if ($lamaran->hasApplied($id_user, $id_lowongan)) {
            die("Gagal! Anda sudah melamar lowongan ini.");
        }

        $errors = $lamaran->validate($_FILES);
        if (!empty($errors)) {
            foreach ($errors as $error) {
                echo "$error<br>";
            }
            die("Validasi gagal.");
        }

        if ($lamaran->create()) {
            header("Location: index.php?page=riwayat-lamaran");
            exit;
        }

        die("Error saat menyimpan data.");
    }
}
