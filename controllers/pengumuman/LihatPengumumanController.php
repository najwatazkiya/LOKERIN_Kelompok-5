<?php

require_once "models/Pengumuman.php";
require_once "models/User.php";

class LihatPengumumanController {

    public function __construct($conn) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $GLOBALS['db'] = $conn;
    }

    private function pengumumanModel() {
        return new Pengumuman($GLOBALS['db']);
    }

    private function userModel() {
        return new User($GLOBALS['db']);
    }

    private function tampilPengumuman($viewPath, $data = []) {
        extract($data);
        include $viewPath;
    }

    private function getUserInfo() {
        return [
            'id'   => $_SESSION['user_id'],
            'role' => $_SESSION['role'] ?? 'pelamar'
        ];
    }


    public function index() {

        $userInfo = $this->getUserInfo();
        $id_user  = $userInfo['id'];
        $role     = $userInfo['role'];

        if ($role === 'perusahaan') {

            $pengumuman = $this->pengumumanModel()->getByHRD($id_user);
            $company    = $this->userModel()->getById($id_user);

            $this->tampilPengumuman("views/pengumuman/lihat_hrd.php", [
                'pengumuman' => $pengumuman,
                'company'    => $company
            ]);

        } else {

            $pengumuman = $this->pengumumanModel()->getByUserLamaran($id_user);

            $this->tampilPengumuman("views/pengumuman/lihat_plm.php", [
                'pengumuman' => $pengumuman
            ]);
        }
    }
}
