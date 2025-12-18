<?php
require_once "models/Lamaran.php";
require_once "models/Lowongan.php";
require_once "models/User.php";
require_once "models/Pengumuman.php";
require_once "models/Dashboard.php";
require_once "config/database.php";
require_once "models/HRD.php";

class DashboardController {

    // Cek apakah user sudah login
    private function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }
    }

    // Cek role hrd
    private function checkHRDRole() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'perusahaan') {
            header("Location: index.php?page=login");
            exit;
        }
    }

    // Redirect ke halaman tertentu
    private function redirect($page) {
        header("Location: index.php?page=$page");
        exit;
    }

    // Render view
    private function tampilDashboard($viewPath, $data = []) {
        extract($data);
        include $viewPath;
    }

    // Dashboard pelamar
    public function dashboard_plm() {
        // Ambil lamaran user
         $this->checkAuth();

        // Inisialisasi model
        $db = new Database();
        $conn = $db->connect();
        
        $HRDModel = new HRD($conn);
        $pengumumanModel = new Pengumuman($conn);

        // Ambil semua lowongan
        $lowongan = $HRDModel->getAll();

        // Ambil pengumuman
        $pengumuman = $pengumumanModel->getRecentByUserLamaran($_SESSION['user_id'], 3);

        // Render view dengan data
        $this->tampilDashboard("views/dashboard_plm.php", [
            'lowongan' => $lowongan,
            'pengumuman' => $pengumuman
        ]);
    }
    
    // Dashboard HRD/Perusahaan
    public function dashboard_hrd() {
        $this->checkHRDRole();

        $id_perusahaan = $_SESSION['user_id'];

        // Inisialisasi model
        $db = new Database();
        $conn = $db->connect();
        
        $userModel = new User($conn);
        $dashboardModel = new Dashboard($conn);
        $pengumumanModel = new Pengumuman($conn);

        // Ambil data perusahaan menggunakan User model
        $company = $userModel->getById($id_perusahaan);

        // Ambil lowongan perusahaan
        $lowongan = $dashboardModel->getLowonganByHRD($id_perusahaan);

        // Ambil pelamar
        $pelamar = $dashboardModel->getPelamarByHRD($id_perusahaan);

        // Chart statistik
        list($posisi_chart, $jumlah_chart) = $dashboardModel->getChartPelamar($id_perusahaan);

        // Ambil pengumuman perusahaan
        $pengumuman = $pengumumanModel->getByHRD($id_perusahaan);

        // Render view dengan data
        $this->tampilDashboard("views/dashboard_prs.php", [
            'company' => $company,
            'lowongan' => $lowongan,
            'pelamar' => $pelamar,
            'posisi_chart' => $posisi_chart,
            'jumlah_chart' => $jumlah_chart,
            'pengumuman' => $pengumuman
        ]);
    }

}