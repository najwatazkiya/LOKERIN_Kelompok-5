<?php

require_once "config/database.php";

class HRD {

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


    public function getAll() {

        $query = "
            SELECT 
                l.*, 
                u.nama AS perusahaan,
                u.photo AS logo
            FROM lowongan l
            JOIN users u ON l.id_perusahaan = u.id
            ORDER BY l.id DESC
        ";

        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

        public function getById($id) {

        $query = "
            SELECT 
                l.*, 
                u.nama AS perusahaan,
                u.photo AS logo
            FROM lowongan l
            JOIN users u ON l.id_perusahaan = u.id
            WHERE l.id = ?
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $data = $stmt->get_result()->fetch_assoc();

        if ($data) {
            foreach ($data as $key => $value) {
                $this->$key = $value;  
            }
        }

        return $data;
    }

    public function getByCompany($company_id) {

        $query = "
            SELECT 
                l.*, 
                u.nama AS perusahaan,
                u.photo AS logo
            FROM lowongan l
            JOIN users u ON l.id_perusahaan = u.id
            WHERE l.id_perusahaan = ?
            ORDER BY l.id DESC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $company_id);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }



}