<?php include "views/template/sidebar_prs.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Lowongan - Lokerin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            display: flex;
            background-color: #f5f5f5;
            font-family: 'Poppins', sans-serif;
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

        .back {
            display: inline-block;
            margin: 20px 0;
            text-decoration: none;
            color: #555;
            font-size: 16px;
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

        .form-box {
            background: #fff;
            padding: 35px;
            border-radius: 22px;
            width: 80%;
            margin: auto;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }

        .form-box h2 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 25px;
            font-weight: bold;
            color: #143C6D;
        }

        .form-row {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
        }

        .input-box, textarea, select {
            width: 100%;
            padding: 14px 20px;
            border-radius: 18px;
            border: 1px solid #ccc;
            background: #E5E7EB;
            font-size: 15px;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .input-file {
            padding: 10px;
            background: #E5E7EB;
            border-radius: 18px;
        }

        .button {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 25px;
        }

        .btn-blue {
            background: #143C6D;
            padding: 12px 40px;
            border-radius: 25px;
            color: #fff;
            border: none;
            font-size: 16px;
            text-decoration: none;
        }

        .btn-red {
            background: #B91C1C;
            padding: 12px 40px;
            border-radius: 25px;
            color: #fff;
            text-decoration: none;
            font-size: 16px;
        }
    </style>
</head>

<body>

<div class="main">

    <div class="header">
        <h1>Edit Lowongan</h1>
        <?php
          $profile_photo = !empty($company['photo']) ? $company['photo'] : "assets/default-profile.png";
        ?>

        <a href="index.php?page=profil">
           <img src="<?= $profile_photo ?>" class="profile-icon" alt="Foto Profil">
        </a>
    </div>

    <a href="index.php?page=company-lowongan" class="back">← Kembali</a>

    <div class="job-header">
        <img src="<?= $data['logo'] ?>" alt="Logo">
        <div>
            <h2><?= htmlspecialchars($data['perusahaan']) ?></h2>
            <p><?= $data['posisi'] ?></p>
        </div>
    </div>

    <div class="form-box">
        <h2>Ubah Lowongan</h2>

        <form action="index.php?page=update-lowongan" method="POST" enctype="multipart/form-data">

            <input type="hidden" name="id" value="<?= $data['id'] ?>">
            <input type="hidden" name="logo_lama" value="<?= $data['logo'] ?>">

            <div class="form-row">
                <label>Posisi :</label>
                <input type="text" name="posisi" value="<?= $data['posisi'] ?>" class="input-box" required>
            </div>

            <div class="form-row">
                <label>Deskripsi :</label>
                <textarea name="deskripsi" required><?= $data['deskripsi'] ?></textarea>
            </div>

            <div class="form-row">
                <label>Kualifikasi :</label>
                <textarea name="kualifikasi" required><?= $data['kualifikasi'] ?></textarea>
            </div>

            <div class="form-row">
                <label>Tipe Pekerjaan :</label>
                <select name="tipe" class="input-box" required>
                    <option value="Full-time" <?= $data['tipe']=="Full-time"?"selected":"" ?>>Full-time</option>
                    <option value="Part-time" <?= $data['tipe']=="Part-time"?"selected":"" ?>>Part-time</option>
                    <option value="Internship" <?= $data['tipe']=="Internship"?"selected":"" ?>>Internship</option>
                    <option value="Freelance" <?= $data['tipe']=="Freelance"?"selected":"" ?>>Freelance</option>
                </select>
            </div>

            <div class="form-row">
                <label>Gaji :</label>
                <input type="text" name="gaji" class="input-box" value="<?= $data['gaji'] ?>" required>
            </div>

            <div class="form-row">
                <label>Lokasi :</label>
                <input type="text" name="lokasi" class="input-box" value="<?= $data['lokasi'] ?>" required>
            </div>

            <div class="form-row">
                <label>Kontak :</label>
                <input type="text" name="kontak" class="input-box" value="<?= $data['kontak'] ?>" required>
            </div>

            <div class="form-row">
                <label>Batas :</label>
                <input type="date" name="batas" class="input-box" value="<?= $data['batas'] ?>" required>
            </div>


            <div class="button">
                <button type="submit" class="btn-blue">Simpan</button>
                <a href="index.php?page=detail-lowongan-prs&id=<?= $data['id'] ?>" class="btn-red">Batal</a>
            </div>

        </form>
    </div>

</div>

</body>
</html>
