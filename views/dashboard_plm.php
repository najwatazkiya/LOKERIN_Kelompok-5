<?php include "views/template/sidebar_plm.php"; ?>

<?php
// Pastikan $lamaran, $lowongan, dan $pengumuman dikirim dari controller
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Dashboard - Lokerin</title>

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
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #2C5F8D;
        }

        .section {
            margin-bottom: 40px;
        }

        .section-header {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #595959ff;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-header a {
            font-size: 14px;
            text-decoration: none;
            color: #2C5F8D;
            transition: 0.2s;
        }

        .section-header a:hover {
            color: #1e4566;
        }

        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .announcement-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
            padding: 20px;
            transition: 0.2s;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }

        .announcement-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, #2C5F8D, #4A90E2);
        }

        .announcement-card:hover {
            transform: translateY(-3px);
            box-shadow: 0px 4px 15px rgba(0,0,0,0.15);
        }

        .announcement-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .announcement-logo {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #2C5F8D;
        }

        .announcement-company {
            font-size: 14px;
            font-weight: 600;
            color: #2C5F8D;
        }

        .announcement-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            line-height: 1.4;
        }

        .announcement-content {
            font-size: 13px;
            color: #666;
            line-height: 1.6;
            margin-bottom: 12px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .announcement-date {
            font-size: 11px;
            color: #999;
            text-align: right;
            margin-top: auto;
        }

        .announcement-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #FF6B6B;
            color: white;
            font-size: 10px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 12px;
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

        .company-logo {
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
            font-size: 15px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 4px;
        }

        .job-title {
            font-size: 14px;
            text-align: center;
            margin-bottom: 8px;
        }

        .job-type, .job-location {
            font-size: 12px;
            text-align: center;
            color: #888;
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
            transition: 0.2s;
        }

        .detail-btn:hover {
            background-color: #1e4566;
        }

        .empty-message {
            text-align: center;
            color: #999;
            font-size: 14px;
            padding: 40px;
            background: white;
            border-radius: 15px;
            grid-column: 1 / -1;
        }

        hr {
            border: none;
            border-top: 2px solid #e0e0e0;
            margin: 40px 0;
        }
    </style>
</head>

<body>

<div class="main">

    <div class="header">
        <h1>Dashboard</h1>
        <a href="index.php?page=profil" class="profile-wrapper">
            <img src="<?= $_SESSION['photo'] ?? 'default.png' ?>" class="profile-icon">
        </a>
    </div>
    
    <div class="section">
        <div class="section-header">
            <span> Pengumuman Terbaru</span>
            <a href="index.php?page=company-pengumuman">Selengkapnya ></a>
        </div>

        <div class="cards-container">
            <?php if (empty($pengumuman)): ?>
                <div class="empty-message">
                    Belum ada pengumuman untuk saat ini
                </div>
            <?php else: ?>
                <?php foreach (array_slice($pengumuman, 0, 3) as $p): ?>
                <div class="announcement-card">                    
                    <span class="announcement-badge">BARU</span>

                    <div class="announcement-header">
                        <?php 
                            $logo = !empty($p['logo_perusahaan']) ? $p['logo_perusahaan'] : 'assets/uploads/default-logo.png';
                        ?>
                        <img src="<?= htmlspecialchars($logo) ?>" class="announcement-logo">
                        <div class="announcement-company">
                            <?= htmlspecialchars($p['nama_perusahaan']) ?>
                        </div>
                    </div>

                    <div class="announcement-title">
                        <?= htmlspecialchars($p['judul']) ?>
                    </div>

                    <div class="announcement-content">
                        <?= htmlspecialchars($p['isi']) ?>
                    </div>

                    <div class="announcement-date">
                        <?= date("d M Y, H:i", strtotime($p['tanggal'])) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <hr>

    <div class="section">
        <div class="section-header">
            <span>Lowongan Tersedia</span>
            <a href="index.php?page=cari-lowongan">Selengkapnya ></a>
        </div>

        <div class="cards-container">
            <?php if (empty($lowongan)): ?>
                <div class="empty-message">
                    Belum ada lowongan tersedia untuk saat ini
                </div>
            <?php else: ?>
                <?php foreach ($lowongan as $job): ?>
                <div class="job-card">
                    <img src="<?= $job['logo'] ?>" class="company-logo">

                    <div class="company-name"><?= $job['perusahaan'] ?></div>
                    <div class="job-title"><?= $job['posisi'] ?></div>

                    <div class="job-type"><?= $job['tipe'] ?></div>
                    <div class="job-location"><?= $job['lokasi'] ?></div>

                    <a href="index.php?page=detail-lowongan&id=<?= $job['id'] ?>" class="detail-btn">
                        Detail
                    </a>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</div>

</body>
</html>