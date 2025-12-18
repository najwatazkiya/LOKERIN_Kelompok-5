<?php include "views/template/sidebar_prs.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Dashboard Perusahaan - Lokerin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            background-color: #f5f5f5;
        }

        .main {
            flex: 1;
            margin-left: 250px;
            padding: 30px 40px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #ddd;
        }

        .header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #2C5F8D;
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

        .section {
            margin-bottom: 40px;
        }

        .section-header {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            color : #595959ff;
        }

        .section-statistik {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 5px;
            display: flex;
            justify-content: center;
            color : #595959ff;
        }

        .section-header a {
            font-size: 14px;
            text-decoration: none;
            color: #2C5F8D;
        }

        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .job-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
            padding: 24px;
            transition: 0.2s;
        }

        .job-card:hover {
            transform: translateY(-3px);
            box-shadow: 0px 4px 15px rgba(0,0,0,0.15);
        }

        .pelamar-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin: auto;
            display: block;
            margin-bottom: 12px;

            border: 4px solid #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            background-color: white;
            padding: 3px;
            transition: 0.3s;
        }

        .company-name {
            font-size: 16px;
            font-weight: 600;
            text-align: center;
        }

        .job-title {
            font-size: 14px;
            text-align: center;
            margin-bottom: 8px;
        }

        .job-type, .job-location {
            font-size: 12px;
            text-align: center;
            color: #666;
        }

        .detail-btn {
            display: block;
            background-color: #2C5F8D;
            padding: 10px 20px;
            text-align: center;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 12px;
        }

        .pelamar-card {
            text-align: center;
            background: white;
            border-radius: 15px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .pelamar-photo {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            margin: auto;
            margin-bottom: 10px;
        }

        .pelamar-name {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .pelamar-posisi {
            font-size: 14px;
            color: #888;
        }

    
        .chart-box {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            max-height: 900px;    
            overflow-y: auto;
        }

        .progress-wrapper {
            display: flex;
            gap: 30px;
            flex-direction: column; 
        }

        .progress-circle {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: conic-gradient(#1b4e7a var(--progress), #e9e9e9 0);
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            margin: auto;
        }

        .progress-circle::before {
            content: "";
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 50%;
            position: absolute;
        }

        .progress-value {
            position: relative;
            font-size: 22px;
            font-weight: 700;
            color: #1b4e7a;
        }

        .progress-item {
            text-align: center;
            width: 100%;
            margin-bottom: 25px;
        }

        .progress-title {
            font-size: 14px;
            font-weight: 600;
            margin-top: 10px;
        }

        .progress-desc {
            font-size: 11px;
            width: 90%;
            margin: auto;
            color: #555;
        }

        .content-wrapper {
            display: flex;
            gap: 30px;
        }

        .left-column {
            flex: 2;
        }

        .right-column {
            flex: 1;
        }

    </style>
</head>

<body>

<div class="main">

    <div class="header">
        <h1>Dashboard</h1>
            <?php
            $profile_photo = !empty($company['photo']) ? $company['photo'] : "assets/default-profile.png";
            ?>
           <a href="index.php?page=profil">
                <img src="<?= $profile_photo ?>" class="profile-icon" alt="Foto Profil">
            </a>

    </div>

    <div class="content-wrapper">
        <div class="left-column">

           <div class="section">
                <div class="section-header">
                    <span>Lowongan Anda</span>
                    <a href="index.php?page=company-lowongan">Selengkapnya ></a>
                </div>

                <div class="cards-container">
                    <?php if (empty($lowongan)): ?>
                        <p style="text-align:center; color:#999; grid-column: 1/-1;">Belum ada lowongan.</p>
                    <?php else: ?>
                        <?php foreach (array_slice($lowongan, 0, 3) as $job): ?>
                        <div class="job-card">
                            <img src="<?= $job['logo'] ?>" class="pelamar-photo">

                            <div class="company-name"><?= $job['perusahaan'] ?></div>
                            <div class="job-title"><?= $job['posisi'] ?></div>

                            <div class="job-type"><?= $job['tipe'] ?></div>
                            <div class="job-location"><?= $job['lokasi'] ?></div>

                            <a href="index.php?page=detail-lowongan-prs&id=<?= $job['id'] ?>" class="detail-btn">Detail</a>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="section">
                <div class="section-header">
                    <span>Data Pelamar</span>
                    <a href="index.php?page=company-pelamar">Selengkapnya ></a>
                </div>

                <div class="cards-container">
                <?php if (!empty($pelamar)): ?>
                    <?php foreach (array_slice($pelamar, 0, 3) as $p): ?>
                    <div class="pelamar-card">
                        <img src="<?= $p['photo_user'] ?>" class="pelamar-photo">
                        <div class="pelamar-name"><?= $p['nama'] ?></div>
                        <div class="pelamar-posisi"><?= $p['posisi'] ?></div>

                        <a href="index.php?page=detail-pelamar&id=<?= $p['id_lamaran'] ?>" class="detail-btn">Detail</a>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align:center; color:#999; grid-column: 1/-1;">Tidak ada pelamar.</p>
                <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="right-column">

            <div class="section">

                <div class="chart-box">
                    <div class="progress-wrapper">

                        <div class="section-statistik">
                            <span>Statistik Pelamar</span>
                        </div>
                        <?php $total_pelamar = array_sum($jumlah_chart); ?>

                        <?php foreach ($posisi_chart as $i => $nama_posisi): ?>
                            <?php 
                                $jumlah = $jumlah_chart[$i];
                                $persen = ($total_pelamar > 0) ? round(($jumlah / $total_pelamar) * 100) : 0;
                            ?>
                        <div class="progress-item">

                            <div class="progress-circle" style="--progress: <?= $persen ?>%;">
                                <div class="progress-value"><?= $persen ?>%</div>
                            </div>

                            <div class="progress-title"><?= $nama_posisi ?></div>
                            <div class="progress-desc">
                                Pelamar posisi ini mencapai <?= $persen ?>% dari total pelamar.
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>


</body>
</html>
