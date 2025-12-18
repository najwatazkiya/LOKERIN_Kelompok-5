<?php

class Pelamar
{
    private $conn;
    private $idLamaran;
    private $idLowongan;
    private $idUser;
    private $nama;
    private $ttl;
    private $jenisKelamin;
    private $alamat;
    private $cv;
    private $dokumen;
    private $tanggal;
    private $status;
    private $photo;
    private $posisi;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    private function fill(array $data)
    {
        $this->idLamaran    = $data['id_lamaran'] ?? null;
        $this->idLowongan   = $data['id_lowongan'] ?? null;
        $this->idUser       = $data['id_user'] ?? null;
        $this->nama         = $data['nama'] ?? null;
        $this->ttl          = $data['ttl'] ?? null;
        $this->jenisKelamin = $data['jenis_kelamin'] ?? null;
        $this->alamat       = $data['alamat'] ?? null;
        $this->cv           = $data['cv'] ?? null;
        $this->dokumen      = $data['dokumen'] ?? null;
        $this->tanggal      = $data['tanggal'] ?? null;
        $this->status       = $data['status'] ?? null;
        $this->photo        = $data['photo'] ?? null;
        $this->posisi       = $data['posisi'] ?? null;
    }

    public function getPelamarById($id)
    {
        $stmt = $this->conn->prepare("
            SELECT 
                l.id AS id_lamaran,
                l.id_lowongan,
                l.id_user,
                l.nama,
                l.ttl,
                l.jenis_kelamin,
                l.alamat,
                l.cv,
                l.dokumen,
                l.tanggal,
                l.status,
                u.photo,
                lw.posisi
            FROM lamaran l
            JOIN users u ON l.id_user = u.id
            JOIN lowongan lw ON l.id_lowongan = lw.id
            WHERE l.id = ?
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $data = $stmt->get_result()->fetch_assoc();
        if ($data) {
            $this->fill($data);
            return $this;
        }

        return null;
    }

    public function getAllPelamar($idPerusahaan)
    {
        $stmt = $this->conn->prepare("
            SELECT 
                l.id AS id_lamaran,
                l.nama,
                u.photo,
                lw.posisi
            FROM lamaran l
            JOIN users u ON l.id_user = u.id
            JOIN lowongan lw ON l.id_lowongan = lw.id
            WHERE lw.id_perusahaan = ?
            ORDER BY l.id DESC
        ");

        $stmt->bind_param("i", $idPerusahaan);
        $stmt->execute();

        $result = [];
        foreach ($stmt->get_result() as $row) {
            $pelamar = new Pelamar($this->conn);
            $pelamar->fill($row);
            $result[] = $pelamar;
        }

        return $result;
    }

    // getter
    public function getNama() { return $this->nama; }
    public function getPhoto() { return $this->photo; }
    public function getPosisi() { return $this->posisi; }
    public function getStatus() { return $this->status; }
    public function getIdLamaran() { return $this->idLamaran; }
    public function getTanggal() { return $this->tanggal; }
    public function getTTL() { return $this->ttl; }
    public function getJK() { return $this->jenisKelamin; }
    public function getCV() { return $this->cv; }
    public function getDokumen() { return $this->dokumen; }
    public function getAlamat() { return $this->alamat; }
}
