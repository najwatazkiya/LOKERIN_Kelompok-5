<?php include "views/template/sidebar_prs.php"; ?>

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
            background-color: #f5f5f5;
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
            color: #2C5F8D;
            font-weight: 700;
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
            cursor: pointer;
            border : 1px solid #000;
        }

        .back {
            text-decoration: none;
            color: #666;
            display: inline-block;
            margin-bottom: 10px;
            font-size : 16px;
        }

        .job-card {
            background-color: white;
            border-radius: 15px;
            padding: 48px;
            box-shadow: 0px 3px 8px rgba(0,0,0,0.1);
            font-size : 16px;
            margin-top: 10px;
            margin-left: 80px;
            margin-right: 80px;
        }

        .job-header {
            display: flex;
            align-items: center;
            margin-bottom: 32px;
            font-size: 20px;
            margin-left: 240px;
        }

        .job-header img {
            width: 150px;
            height: 150px;
            margin-right: 40px;
            border-radius: 100%;
            object-fit: cover;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.3);
        }

        .job-header h2 {
            font-size: 22px;
            margin-bottom: 5px;
        }

        .job-header p {
            color: #777;
        }

        .add-btn {
            background-color: #1E4C8B;
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-container {
            text-align: right;
            margin-bottom: 20px;
        }

        .add-btn:hover {
            background-color: #153a6a;
        }

        .section-title {
            font-weight: bold;
            margin-top: 10px;
        }

        .job-detail {
            color: #333;
            font-size: 16px;
        }

        .job-detail ul {
            margin-left: 20px;
            margin-top: 5px;
        }

        .footer-info {
            margin-top: 20px;
            font-size: 16px;
            color: #555;
        }
    </style>
</head>

<body>
    <div class="main">
        <div class="header">
            <h1>Lowongan Tersedia</h1>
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

        <a href="index.php?page=company-lowongan" class="back">← Kembali</a>

        <div class="job-header">
            <img src="<?= $data['logo'] ?>" alt="logo">
            <div>
                <h2><?= htmlspecialchars($data['perusahaan']) ?></h2>
                <p><?= $data['posisi'] ?></p>
            </div>
        </div>

        <div class="job-card">
            <div class="job-detail">
                <h3>Deskripsi :</h3>
                <ul>
                    <p><?= nl2br($data['deskripsi']) ?></p>
                </ul>
                <br>

                <h3>Kualifikasi yang Dibutuhkan:</h3>
                <ul>
                    <p class="section-tittle"><?= nl2br($data['kualifikasi']) ?></p>
                </ul>
                <br>

                <h3>Tipe Pekerjaan :</h3>
                <ul>
                    <p><?= $data['tipe'] ?></p>
                </ul>
                <br>


                <h3>Gaji :</h3>
                <ul>
                    <p><?= $data['gaji'] ?></p>
                </ul>
                <br>

                <h3>Lokasi :</h3>
                <ul>
                    <p><?= nl2br($data['lokasi']) ?></p>
                </ul>
                <br>

                <h3>Kontak :</h3>
                <ul>
                    <p><?= nl2br($data['kontak']) ?></p>
                </ul>
                <br>

                <h3>Batas Lowongan :</h3>
                <ul>
                    <p><?= nl2br($data['batas']) ?></p>
                </ul>

            </div>

            <div style="margin-top: 30px; text-align:center; ">

                <a href="index.php?page=edit-lowongan&id=<?= $data['id'] ?>" 
                class="add-btn"
                style="background:#1E4C8B; padding:10px 28px; border-radius:10px; color:white; text-decoration:none;">
                    Ubah 
                </a>

                <a href="index.php?page=hapus-lowongan&id=<?= $data['id'] ?>" 
                onclick="return confirm('Yakin ingin menghapus lowongan ini?')"
                class="add-btn"
                style="background:#B91C1C; padding:10px 28px; border-radius:10px; color:white; text-decoration:none; margin-left:20px;">
                     Hapus
                </a>

            </div>
        </div>
    </div>
</body>
</html>