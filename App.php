<?php

class App {

    private $conn;
    private $route;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->route = $_GET['page'] ?? 'dashboard';
    }

    public function run() {
        $routes = [
            "login"                 => ["AuthController", "loginPage"],
            "register"              => ["AuthController", "registerPage"],
            "login_action"          => ["AuthController", "login"],
            "register_action"       => ["AuthController", "register"],
            "logout"                => ["AuthController", "logout"],

            "cari-lowongan"         => ["lowongan/CariLowonganController", "index"],
            "daftar-lowongan"       => ["lowongan/DaftarLowonganController", "index"],
            "tambah-lowongan"       => ["lowongan/TambahLowonganController", "create"],
            "store-lowongan"        => ["lowongan/TambahLowonganController", "store"],
            "edit-lowongan"         => ["lowongan/EditLowonganController", "edit"],
            "update-lowongan"       => ["lowongan/EditLowonganController", "update"],
            "hapus-lowongan"        => ["lowongan/HapusLowonganController", "delete"],
            "detail-lowongan"       => ["lowongan/DetailLowonganController", "index"],
            "detail-lowongan-prs"   => ["lowongan/DetailLowonganController", "detail"],

            "tambah-lamaran"        => ["lamaran/AjukanLamaranController", "form"],
            "store-lamaran"         => ["lamaran/AjukanLamaranController", "store"],
            "riwayat-lamaran"       => ["lamaran/RiwayatLamaranController", "index"],
            "detail-lamaran"        => ["lamaran/DetailLamaranController", "detail"],

            "profil"                => ["ProfilController", "index"],
            "update-photo"          => ["ProfilController", "updatePhoto"],

            "dashboard_pelamar"     => ["DashboardController", "dashboard_plm"],

            "company-dashboard"     => ["DashboardController", "dashboard_hrd"],
            "company-lowongan"      => ["lowongan/DaftarLowonganController", "index"],
            "company-pelamar"       => ["LihatPelamarController", "index"],
            "detail-pelamar"        => ["LihatPelamarController", "detail"],
            "company-pengumuman"    => ["pengumuman/LihatPengumumanController", "index"],
            "tambah-pengumuman"     => ["pengumuman/TambahPengumumanController", "create"],
            "tambah-pengumuman-action"  => ["pengumuman/TambahPengumumanController", "store"]
        ];

        $this->dispatch($routes);
    }

    private function dispatch($routes) {
        if (!array_key_exists($this->route, $routes)) {
            die("404 - Page not found");
        }

        [$controllerPath, $method] = $routes[$this->route];

        require_once "controllers/$controllerPath.php";

        $parts = explode("/", $controllerPath);
        $controllerClass = end($parts);

        $obj = new $controllerClass($this->conn);
        $obj->$method();
    }

}
