<?php
require_once "models/Lowongan.php";

    class HapusLowonganController {

        private $conn;
        public function __construct($db) {
            $this->conn = $db;
        }

        public function delete() {
            $model = new Lowongan($this->conn);
            $model->deleteLowongan($_GET['id']);

            header("Location: index.php?page=daftar-lowongan");
        }

}