<?php include "views/template/sidebar_prs.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman - Lokerin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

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
            padding: 40px 50px;
        }

        /* HEADER */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 25px;
            border-bottom: 2px solid #e0e0e0;
            margin-bottom: 35px;
        }

        .header h1 {
            font-size: 34px;
            font-weight: 700;
            color: #143C6D;
        }

        .profile-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #143C6D;
            cursor: pointer;
        }

        .add-wrapper {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 25px;
        }

        .btn-add {
            background: #143C6D;
            color: white;
            padding: 12px 22px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            transition: 0.2s ease;
        }

        .btn-add:hover {
            background: #0f2e55;
        }

        .list-container {
            margin-top: 10px;
        }

        .card {
            background: white;
            padding: 25px 30px;
            border-radius: 16px;
            margin-bottom: 20px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.08);
            transition: 0.25s ease;
        }

        .card:hover {
            box-shadow: 0px 5px 18px rgba(0,0,0,0.16);
            transform: translateY(-2px);
        }

        .company-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            gap: 12px;
        }

        .company-logo {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #143C6D;
        }

        .company-name {
            font-size: 22px;
            font-weight: 700;
            color: #143C6D;
        }

        .judul {
            margin-top: 12px;
            font-size: 20px;
            font-weight: 600;
            color: #143C6D;
        }

        .isi {
            margin-top: 8px;
            font-size: 15px;
            line-height: 1.7;
            color: #333;
        }

        .tanggal {
            margin-top: 18px;
            font-size: 13px;
            text-align: right;
            color: #666;
        }

    </style>
</head>

<body>
    <div class="main">

        <div class="header">
            <h1>Pengumuman</h1>
            <a href="index.php?page=profil">
                <img src="<?= $_SESSION['photo'] ?? 'profile1.jpg' ?>" class="profile-icon">
            </a>
        </div>

        <div class="add-wrapper">
            <a href="index.php?page=tambah-pengumuman" class="btn-add">+ Tambah Pengumuman</a>
        </div>

        <div class="list-container">
            <?php if (empty($pengumuman)): ?>
                <p style="text-align:center; color:#777; font-size:15px;">Belum ada pengumuman.</p>

            <?php else: ?>
                <?php foreach ($pengumuman as $p): ?>
                    <div class="card">

                        <div class="company-header">
                            <img src="<?= htmlspecialchars($p['logo_perusahaan']) ?>" class="company-logo">
                            <div class="company-name"><?= htmlspecialchars($p['nama_perusahaan']) ?></div>
                        </div>

                        <hr style="border:0; border-top:1px solid #ddd; margin:15px 0;">

                        <div class="judul"><?= htmlspecialchars($p['judul']) ?></div>

                        <div class="isi"><?= nl2br(htmlspecialchars($p['isi'])) ?></div>

                        <div class="tanggal">
                            Diposting pada: <?= date("d M Y - H:i", strtotime($p['tanggal'])) ?>
                        </div>

                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>
</body>
</html>
