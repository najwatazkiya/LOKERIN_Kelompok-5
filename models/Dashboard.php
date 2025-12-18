<?php

class Dashboard {

    private $db;
    private $lowongan;
    private $pelamar;
    private $chartPosisi;
    private $chartJumlah;
    private $totalLowongan;
    private $totalPelamar;

    public function __construct($db) {
        $this->db = $db;
        $this->lowongan = [];
        $this->pelamar = [];
        $this->chartPosisi = [];
        $this->chartJumlah = [];
        $this->totalLowongan = 0;
        $this->totalPelamar = 0;
    }

    public function getLowonganByHRD($id_perusahaan) {
        $sql = "SELECT l.*, u.nama as perusahaan, u.photo as logo 
                FROM lowongan l
                JOIN users u ON l.id_perusahaan = u.id
                WHERE l.id_perusahaan = ?
                ORDER BY l.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id_perusahaan);
        $stmt->execute();

        $this->lowongan = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        return $this->lowongan;
    }

    public function getPelamarByHRD($id_perusahaan) {
        $sql = "SELECT lm.id as id_lamaran, lm.nama, lw.posisi, u.photo as photo_user
                FROM lamaran lm
                JOIN lowongan lw ON lm.id_lowongan = lw.id
                JOIN users u ON lm.id_user = u.id
                WHERE lw.id_perusahaan = ?
                ORDER BY lm.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id_perusahaan);
        $stmt->execute();

        $this->pelamar = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        return $this->pelamar;
    }

    public function getChartPelamar($id_perusahaan) {
        $sql = "SELECT lw.posisi, COUNT(lm.id) as jumlah
                FROM lowongan lw
                LEFT JOIN lamaran lm ON lw.id = lm.id_lowongan
                WHERE lw.id_perusahaan = ?
                GROUP BY lw.posisi";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id_perusahaan);
        $stmt->execute();

        $this->chartPosisi = [];
        $this->chartJumlah = [];

        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $this->chartPosisi[] = $row['posisi'];
            $this->chartJumlah[] = (int)$row['jumlah'];
        }

        return [$this->chartPosisi, $this->chartJumlah];
    }

    public function getTotalLowongan($id_perusahaan) {
        $sql = "SELECT COUNT(*) as total FROM lowongan WHERE id_perusahaan = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id_perusahaan);
        $stmt->execute();

        $this->totalLowongan = $stmt->get_result()->fetch_assoc()['total'];
        return $this->totalLowongan;
    }

    public function getTotalPelamar($id_perusahaan) {
        $sql = "SELECT COUNT(DISTINCT lm.id) as total
                FROM lamaran lm
                JOIN lowongan lw ON lm.id_lowongan = lw.id
                WHERE lw.id_perusahaan = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id_perusahaan);
        $stmt->execute();

        $this->totalPelamar = $stmt->get_result()->fetch_assoc()['total'];
        return $this->totalPelamar;
    }
}