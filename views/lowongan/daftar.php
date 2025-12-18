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

        .company-logo {
            width: 120px;
            height: 120px;
            object-fit: contain;
            margin: auto;
            display: block;
            margin-bottom: 12px;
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

        .pelamar-name {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .pelamar-posisi {
            font-size: 14px;
            color: #888;
        }

        .add-wrapper {
            display: flex;
            justify-content: flex-end; 
            margin: 20px 0; 
        }

        .btn-add {
            background: #143C6D;
            padding: 12px 20px;
            border-radius: 25px;
            color: #fff;
            font-size: 16px;
            font-weight: 500;
            text-decoration: none;
        }

    </style>
</head>

<body>

<div class="main">

    <div class="header">
        <h1>Lowongan Tersedia</h1>
        <?php
        $profile_photo = !empty($company['photo']) ? $company['photo'] : 'assets/uploads/default-profile.png';
        ?>

       <a href="index.php?page=profil">
        <?php if (!empty($company['photo'])): ?>
            <img src="<?= htmlspecialchars($profile_photo) ?>" class="profile-icon" alt="Foto Profil" style="width: 65px; height: 65px; border-radius: 50%; object-fit: cover;">
        <?php else: ?>
            <div class="profile-icon">
            <?= strtoupper(substr($company['nama'] ?? 'U', 0, 1)) ?>
            </div>
        <?php endif; ?>
        </a>

    </div>

    <div class="add-wrapper">
    <a href="index.php?page=tambah-lowongan" class="btn-add">+ Tambah Lowongan</a>
</div>


        <div class="cards-container">

            <?php foreach ($lowongan as $job): ?>
            <div class="job-card">
                <img src="<?= $job['logo'] ?>" class="pelamar-photo">

                <div class="company-name"><?= $job['perusahaan'] ?></div>
                <div class="job-title"><?= $job['posisi'] ?></div>

                <div class="job-type"><?= $job['tipe'] ?></div>
                <div class="job-location"><?= $job['lokasi'] ?></div>

                <a href="index.php?page=detail-lowongan-prs&id=<?= $job['id'] ?>" class="detail-btn">
                    Detail
                </a>
            </div>
            <?php endforeach; ?>

        </div>

</div>

</body>
