<?php

class Pengumuman
{
    private $conn;
    private $id;
    private $id_perusahaan;
    private $id_lowongan;
    private $judul;
    private $isi;
    private $tanggal;
    private $nama_perusahaan;
    private $logo_perusahaan;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // fill data ke atribut
    public function fill(array $data)
    {
        $this->id              = $data['id'] ?? null;
        $this->id_perusahaan   = $data['id_perusahaan'] ?? null;
        $this->id_lowongan     = $data['id_lowongan'] ?? null;
        $this->judul           = $data['judul'] ?? null;
        $this->isi             = $data['isi'] ?? null;
        $this->tanggal         = $data['tanggal'] ?? null;
        $this->nama_perusahaan = $data['nama_perusahaan'] ?? null;
        $this->logo_perusahaan = $data['logo_perusahaan'] ?? null;

        return $this;
    }

    // getter
    public function getId()             { return $this->id; }
    public function getJudul()          { return $this->judul; }
    public function getIsi()            { return $this->isi; }
    public function getTanggal()        { return $this->tanggal; }
    public function getNamaHRD() { return $this->nama_perusahaan; }
    public function getLogoHRD() { return $this->logo_perusahaan; }


    public function getByHRD($id_perusahaan)
    {
        $sql = "
            SELECT 
                p.*,
                (SELECT nama FROM users WHERE id = p.id_perusahaan) AS nama_perusahaan,
                (SELECT photo FROM users WHERE id = p.id_perusahaan) AS logo_perusahaan
            FROM pengumuman p
            WHERE p.id_perusahaan = ?
            ORDER BY p.id DESC
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_perusahaan);
        $stmt->execute();

        
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getByUserLamaran($userId)
    {
        $sql = "
            SELECT DISTINCT 
                p.*,
                u.nama AS nama_perusahaan,
                u.photo AS logo_perusahaan
            FROM pengumuman p
            JOIN users u ON p.id_perusahaan = u.id
            WHERE p.id_perusahaan IN (
                SELECT DISTINCT l.id_perusahaan
                FROM lamaran lm
                JOIN lowongan l ON lm.id_lowongan = l.id
                WHERE lm.id_user = ?
            )
            ORDER BY p.tanggal DESC
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function create($id_perusahaan, $judul, $isi, $id_lowongan = null)
    {
        $sql = "
            INSERT INTO pengumuman
            (id_perusahaan, id_lowongan, judul, isi)
            VALUES (?, ?, ?, ?)
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iiss", $id_perusahaan, $id_lowongan, $judul, $isi);
        return $stmt->execute();
    }

    public function getById($id)
    {
        $sql = "
            SELECT 
                p.*,
                u.nama AS nama_perusahaan,
                u.photo AS logo_perusahaan
            FROM pengumuman p
            JOIN users u ON p.id_perusahaan = u.id
            WHERE p.id = ?
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $data = $stmt->get_result()->fetch_assoc();
        return $data ? $this->fill($data) : null;
    }

    public function getRecentByUserLamaran($userId, $days = 3)
    {
        $sql = "
            SELECT DISTINCT 
                p.*,
                u.nama AS nama_perusahaan,
                u.photo AS logo_perusahaan
            FROM pengumuman p
            JOIN users u ON p.id_perusahaan = u.id
            WHERE p.id_perusahaan IN (
                SELECT DISTINCT l.id_perusahaan
                FROM lamaran lm
                JOIN lowongan l ON lm.id_lowongan = l.id
                WHERE lm.id_user = ?
            )
            AND p.tanggal >= DATE_SUB(NOW(), INTERVAL ? DAY)
            ORDER BY p.tanggal DESC
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $userId, $days);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

}
