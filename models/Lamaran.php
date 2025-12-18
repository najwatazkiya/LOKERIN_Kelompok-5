<?php
require_once "config/database.php";

class Lamaran {
    private $conn;

    private $id;
    private $id_user;
    private $id_lowongan;
    private $nama;
    private $ttl;
    private $jenis_kelamin;
    private $alamat;
    private $cv;
    private $dokumen;

    public function __construct($db = null) {
        $this->conn = $db ?? (new Database())->connect();
    }

    public function setData($data)
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }

      // validasi input
        public function validate($files = [])
        {
            $errors = [];

            // validasi form biasa
            if (empty($this->nama)) $errors[] = "Nama wajib diisi.";
            if (empty($this->ttl)) $errors[] = "Tempat dan Tanggal lahir tidak boleh kosong.";
            if (!in_array($this->jenis_kelamin, ["Laki-Laki", "Perempuan"])) {
                $errors[] = "Jenis kelamin tidak valid.";
            }
            if (empty($this->alamat)) $errors[] = "Alamat wajib diisi.";

            // validasi file upload wajib
            if (!empty($files['cv']['name']) && !empty($files['dokumen']['name'])) {
                $this->cv = $this->uploadFile($files['cv'], "CV");
                $this->dokumen = $this->uploadFile($files['dokumen'], "Dokumen");
            } else {
                $errors[] = "CV dan Dokumen wajib diunggah!";
            }

            return $errors;
        }

    private function uploadFile($file, $type)
    {
        $uploadDir = "assets/upload/";
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileName = basename($file['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (!empty($file['tmp_name'])) {
            move_uploaded_file($file['tmp_name'], $targetPath);
        }
        
        return $targetPath;
    }

    // cek user pernah melamar
    public function hasApplied($userId, $lowonganId)
    {
        $sql = "SELECT id FROM lamaran WHERE id_user=? AND id_lowongan=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $userId, $lowonganId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    // insert data
    public function create()
    {
        $sql = "INSERT INTO lamaran 
                (id_user, id_lowongan, nama, ttl, jenis_kelamin, alamat, cv, dokumen)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "iissssss",
            $this->id_user, $this->id_lowongan, $this->nama, $this->ttl,
            $this->jenis_kelamin, $this->alamat, $this->cv, $this->dokumen
        );

        return $stmt->execute();
    }

    public function getRiwayatByUser($userId)
    {
        $sql = "SELECT lamaran.id AS id_lamaran, lamaran.*, lw.posisi, u.nama AS perusahaan, u.photo AS logo_perusahaan
                FROM lamaran
                JOIN lowongan lw ON lamaran.id_lowongan = lw.id
                JOIN users u ON lw.id_perusahaan = u.id
                WHERE lamaran.id_user = ?
                ORDER BY lamaran.id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT lamaran.*, lw.posisi, u.nama AS perusahaan, u.photo AS logo_perusahaan
                FROM lamaran
                JOIN lowongan lw ON lamaran.id_lowongan = lw.id
                JOIN users u ON lw.id_perusahaan = u.id
                WHERE lamaran.id = ?
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
}
