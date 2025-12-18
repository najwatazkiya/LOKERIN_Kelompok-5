<?php
require_once "models/User.php";
require_once "config/database.php";

class ProfilController {
    private $user;
    private $conn;

    public function __construct($conn) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->conn = $conn;
        $this->user = new User($conn);
        $this->checkAuth();
    }

    private function checkAuth() {
        if (!isset($_SESSION["user_id"])) {
            header("Location: index.php?page=login");
            exit;
        }
    }

    public function index() {
        $userData = $this->user->getById($_SESSION['user_id']);

        if (!$userData) {
            die("User tidak ditemukan");
        }

        // Pilih view berdasarkan role
        if ($userData['role'] === 'pelamar') {
            include "views/profil_plm.php";
        } else {
            include "views/profil_prs.php";
        }
    }

    public function updatePhoto() {
        $user_id = $_SESSION['user_id'];

        if (!empty($_FILES['photo']['name'])) {

            // Generate nama file unik
            $filename = time() . "_" . basename($_FILES['photo']['name']);
            $filepath = "assets/uploads/" . $filename;

            // Upload file 
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $filepath)) {

                // Update database
                $this->user->updatePhoto($user_id, $filepath);

                $_SESSION['photo'] = $filepath;
            }
        }

        header("Location: index.php?page=profil");
        exit;
    }
}
