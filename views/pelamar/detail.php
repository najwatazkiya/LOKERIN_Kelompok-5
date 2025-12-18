<?php include "views/template/sidebar_prs.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pelamar - Lokerin</title>

    <style>
        body {
            display: flex;
            background-color: #f5f5f5;
            font-family: 'Poppins', sans-serif;
        }

        .main {
            flex: 1;
            margin-left: 250px;
            padding: 40px 50px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 18px;
            border-bottom: 2px solid #d8d8d8;
        }

        .header h1 {
            font-size: 30px;
            font-weight: 700;
            color: #2C5F8D;
            margin: 0;
        }

        .back {
            display: inline-block;
            margin-top: 10px;
            margin-bottom: 25px;
            font-size: 15px;
            text-decoration: none;
            color: #555;
            transition: 0.2s;
        }

        .back:hover {
            color: #2C5F8D;
        }

       .pelamar-top {
            width: 80%;
            margin: 30px auto;
            display: flex;
            justify-content: space-between; 
            align-items: flex-start; 
            position: relative; 
        }

        .pelamar-header {
            display: flex;
            align-items: center;
        }

        .pelamar-header img {
            width: 150px;
            height: 150px;
            border-radius: 100%;
            object-fit: cover;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            margin-right: 40px;
        }

        .pelamar-header h2 {
            font-size: 24px;
            margin: 0;
            font-weight: 600;
        }

        .pelamar-header p {
            margin: 5px 0;
            font-size: 15px;
            color: #666;
        }

        .pelamar-actions {
            display: flex;
            gap: 12px;
            margin-top: auto;
        }


        .status-info {
            font-weight: 600;
            color: #555;
        }

        .job-card {
            background: #fff;
            border-radius: 18px;
            padding: 35px;
            width: 80%;
            margin: 0 auto;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            font-size: 16px;

            display: grid;
            grid-template-columns: 1fr 1fr;
            column-gap: 40px;
            row-gap: 20px;
        }

        .info-block p {
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .section-title {
            font-weight: 600;
            font-size: 15px;
            color: #2C5F8D;
        }

        .btn {
            padding: 12px 28px;
            border-radius: 8px;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 15px;
            font-weight: 500;
            transition: 0.2s;
        }

        .btn-accept {
            background-color: #28a745;
        }

        .btn-decline {
            background-color: #dc3545;
        }

        .btn:hover {
            opacity: 0.85;
            transform: translateY(-2px);
        }

        .profile-icon {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background-color: #2C5F8D;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            border : 1px solid #000;
        }

    </style>
</head>

<body>

<div class="main">

    <div class="header">
        <h1>Detail Pelamar</h1>
                   <?php
    $profile_photo = !empty($company['photo']) 
        ? $company['photo'] 
        : 'assets/uploads/default-profile.png';
    ?>

    <a href="index.php?page=profil">
        <?php if (!empty($company['photo'])): ?>
            <img src="<?= htmlspecialchars($profile_photo) ?>" 
                 class="profile-icon" 
                 alt="Foto Profil"
                 style="width: 65px; height: 65px; border-radius: 50%; object-fit: cover;">
        <?php else: ?>
            <div class="profile-icon">
                <?= strtoupper(substr($company['nama'] ?? 'U', 0, 1)) ?>
            </div>
        <?php endif; ?>
    </a>
    </div>

    <a href="index.php?page=company-pelamar" class="back">← Kembali</a>

    <div class="pelamar-top">

        <div class="pelamar-header">
            <img src="<?= $pelamar->getPhoto() ?>" alt="Foto Pelamar">
            <div>
                <h2><?= $pelamar->getNama() ?></h2>
                <p><?= $pelamar->getPosisi() ?></p>
            </div>
        </div>

    </div>

    <div class="job-card">

        <div class="info-block">
            <p><span class="section-title">Tanggal Lamar:</span><br>
                <?= $pelamar->getTanggal() ?>
            </p>

            <p><span class="section-title">Tempat / Tanggal Lahir:</span><br>
                <?= $pelamar->getTTL() ?>
            </p>

            <p><span class="section-title">Jenis Kelamin:</span><br>
                <?= $pelamar->getJK() ?>
            </p>
        </div>

        <div class="info-block">
            <p><span class="section-title">Alamat:</span><br>
                <?= nl2br($pelamar->getAlamat()) ?>
            </p>

            <p><span class="section-title">Curriculum Vitae (CV):</span><br>
                <a href="<?= $pelamar->getCV() ?>" target="_blank">Download CV</a>
            </p>

            <p><span class="section-title">Dokumen Tambahan:</span><br>
                <a href="<?= $pelamar->getDokumen() ?>" target="_blank">Download Dokumen</a>
            </p>
        </div>

    </div>

</div>

</body>
</html>
