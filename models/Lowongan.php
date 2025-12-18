<?php

require_once "config/database.php";

class Lowongan {

    private $conn;
    private $id;
    private $id_perusahaan;
    private $posisi;
    private $deskripsi;
    private $kualifikasi;
    private $tipe;
    private $gaji;
    private $lokasi;
    private $kontak;
    private $batas;
    private $logo;
    private $perusahaan;  

    public function __construct($db) {
        $this->conn = $db;
    }

    public function setDataLow($data)
    {
        $this->id            = $data['id'] ?? null;
        $this->id_perusahaan = $data['id_perusahaan'] ?? null;
        $this->posisi        = $data['posisi'] ?? null;
        $this->deskripsi     = $data['deskripsi'] ?? null;
        $this->kualifikasi   = $data['kualifikasi'] ?? null;
        $this->tipe          = $data['tipe'] ?? null;
        $this->gaji          = $data['gaji'] ?? null;
        $this->lokasi        = $data['lokasi'] ?? null;
        $this->kontak        = $data['kontak'] ?? null;
        $this->batas         = $data['batas'] ?? null;
        $this->logo          = $data['logo'] ?? null;
    }

    public function search($keyword) {

        $key = "%$keyword%";

        $query = "
            SELECT 
                l.*, 
                u.nama AS perusahaan,
                u.photo AS logo
            FROM lowongan l
            JOIN users u ON l.id_perusahaan = u.id
            WHERE l.posisi LIKE ? OR u.nama LIKE ?
            ORDER BY l.id DESC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ss", $key, $key);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function create() {

        $query = "
            INSERT INTO lowongan
            (id_perusahaan, posisi, deskripsi, kualifikasi, tipe, gaji, lokasi, kontak, batas, logo)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";

        $stmt = $this->conn->prepare($query);

        $stmt->bind_param(
            "isssssssss",
            $this->id_perusahaan,
            $this->posisi,
            $this->deskripsi,
            $this->kualifikasi,
            $this->tipe,
            $this->gaji,
            $this->lokasi,
            $this->kontak,
            $this->batas,
            $this->logo
        );

        return $stmt->execute();
    }

    public function updateLowongan() {

        $query = "
            UPDATE lowongan SET
                posisi=?, deskripsi=?, kualifikasi=?, tipe=?, gaji=?, lokasi=?, kontak=?, batas=?, logo=?
            WHERE id=?
        ";

        $stmt = $this->conn->prepare($query);

        $stmt->bind_param(
            "sssssssssi",
            $this->posisi,
            $this->deskripsi,
            $this->kualifikasi,
            $this->tipe,
            $this->gaji,
            $this->lokasi,
            $this->kontak,
            $this->batas,
            $this->logo,
            $this->id
        );

        return $stmt->execute();
    }

    public function deleteLowongan($id) {
        $query = "DELETE FROM lowongan WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}

