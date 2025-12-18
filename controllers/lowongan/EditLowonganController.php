<?php
require_once "models/Lowongan.php";
require_once "models/HRD.php";

class EditLowonganController {

    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }

    public function edit() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $lowongan_id = $_GET['id'];
        $company_id = $_SESSION['user_id'];

        $model = new HRD($this->conn);
        $data = $model->getById($lowongan_id);

        if (!$data) {
            echo "Lowongan tidak ditemukan.";
            exit;
        }

        // data perusahaan
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $company_id);
        $stmt->execute();
        $company = $stmt->get_result()->fetch_assoc();

        include "views/lowongan/edit.php";
    }

    public function update() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $logo_lama = $_POST['logo_lama'] ?? '';
        $lowongan_id = $_POST['id'] ?? 0;

        // Validasi ID lowongan
        if (empty($lowongan_id)) {
            $_SESSION['error'] = "ID lowongan tidak ditemukan!";
            header("Location: index.php?page=company-dashboard");
            exit;
        }

        // Upload logo baru dengan validasi
        $logo = $logo_lama;
        if (!empty($_FILES['logo']['name'])) {
            $target_dir = "assets/uploads/";
            
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            // Validasi tipe file
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $file_type = $_FILES['logo']['type'];
            
            if (!in_array($file_type, $allowed_types)) {
                $_SESSION['error'] = "Format file tidak didukung. Gunakan JPG, PNG, atau GIF.";
                header("Location: index.php?page=edit-lowongan&id=$lowongan_id");
                exit;
            }

            // Validasi ukuran file (max 5MB)
            if ($_FILES['logo']['size'] > 5 * 1024 * 1024) {
                $_SESSION['error'] = "Ukuran file maksimal 5MB.";
                header("Location: index.php?page=edit-lowongan&id=$lowongan_id");
                exit;
            }

            $file_extension = pathinfo($_FILES["logo"]["name"], PATHINFO_EXTENSION);
            $new_filename = time() . "_" . uniqid() . "." . $file_extension;
            $target_file = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES["logo"]["tmp_name"], $target_file)) {
                $logo = $target_file;
                
                // Hapus logo lama jika ada dan bukan default
                if (!empty($logo_lama) && file_exists($logo_lama)) {
                    unlink($logo_lama);
                }
            }
        }

        // Siapkan data untuk update
        $data = [
            'id'          => $lowongan_id,
            'posisi'      => trim($_POST['posisi'] ?? ''),
            'deskripsi'   => trim($_POST['deskripsi'] ?? ''),
            'kualifikasi' => trim($_POST['kualifikasi'] ?? ''),
            'tipe'        => $_POST['tipe'] ?? '',
            'gaji'        => trim($_POST['gaji'] ?? ''),
            'lokasi'      => trim($_POST['lokasi'] ?? ''),
            'kontak'      => trim($_POST['kontak'] ?? ''),
            'batas'       => $_POST['batas'] ?? '',
            'logo'        => $logo
        ];

        // Proses update
        $model = new Lowongan($this->conn);
        $model->setDataLow($data);
        $result = $model->updateLowongan();

        // Cek hasil update
        $affected = $this->conn->affected_rows;
        
        if ($result) {
            if ($affected > 0) {
                $_SESSION['success'] = "Lowongan berhasil diperbarui!";
            } elseif ($affected === 0) {
                $_SESSION['info'] = "Tidak ada perubahan data.";
            } else {
                $_SESSION['error'] = "Terjadi kesalahan saat update.";
            }
            header("Location: index.php?page=detail-lowongan-prs&id=$lowongan_id");
        } else {
            $_SESSION['error'] = "Gagal update lowongan: " . $this->conn->error;
            header("Location: index.php?page=edit-lowongan&id=$lowongan_id");
        }
        exit;
    }
}