<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . "/../models/Lamaran.php";

class ValidateTest extends TestCase
{
    private $lamaran;

    protected function setUp(): void
    {
        $this->lamaran = new Lamaran(null); 
    }

    private function setValidData()
    {
        $this->lamaran->setData([
            "nama"          => "Najwa Tazkiya",
            "ttl"           => "Bandung, 01-01-2002",
            "jenis_kelamin" => "Perempuan",
            "alamat"        => "Bandung Timur"
        ]);
    }

    //  Semua valid
    public function testValidData()
    {
        $this->setValidData();

        $files = [
            "cv"      => ["name" => "cv.pdf"],
            "dokumen" => ["name" => "dokumen.pdf"]
        ];

        $result = $this->lamaran->validate($files);
        $this->assertEmpty($result);
    }

    // nama kosong
    public function testNamaKosong()
    {
        $this->setValidData();
        $this->lamaran->setData(["nama" => ""]);

        $result = $this->lamaran->validate([]);
        $this->assertContains("Nama wajib diisi.", $result);
    }

    // ttl kosong
    public function testTTLKosong()
    {
        $this->setValidData();
        $this->lamaran->setData(["ttl" => ""]);

        $result = $this->lamaran->validate([]);
        $this->assertContains("Tempat dan Tanggal lahir tidak boleh kosong.", $result);
    }

    // jenis kelamin invalid
    public function testJenisKelaminInvalid()
    {
        $this->setValidData();
        $this->lamaran->setData(["jenis_kelamin" => "Alien"]);

        $result = $this->lamaran->validate([]);
        $this->assertContains("Jenis kelamin tidak valid.", $result);
    }

    // alamat kosong
    public function testAlamatKosong()
    {
        $this->setValidData();
        $this->lamaran->setData(["alamat" => ""]);

        $result = $this->lamaran->validate([]);
        $this->assertContains("Alamat wajib diisi.", $result);
    }

    //  file upload kosong
    public function testFileUploadKosong()
    {
        $this->setValidData();

        $files = [
            "cv"      => ["name" => ""],
            "dokumen" => ["name" => ""]
        ];

        $result = $this->lamaran->validate($files);
        $this->assertContains("CV dan Dokumen wajib diunggah!", $result);
    }
}
