<?php include "views/template/sidebar_prs.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Tambah Lowongan - Lokerin</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { display: flex; background-color: #E5E7EB; }
        .main { flex: 1; margin-left: 250px; padding: 30px 40px; background-color: #f5f5f5; }

        .header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 20px; 
            padding-bottom: 20px; 
            border-bottom: 2px solid #ddd; 
        }

        .header h1 { 
            font-size: 32px; 
            color: #2C5F8D; 
            font-weight: 700; 
        }

        .profile-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #ffffff;
            box-shadow: 0px 2px 8px rgba(0,0,0,0.15);
            cursor: pointer;
        }

        .form-box {
            background: #ffffff;
            padding: 40px;
            border-radius: 22px;
            width: 80%;
            margin: 30px auto;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }

        .form-box h2 { 
            text-align: center; 
            font-size: 30px; 
            font-weight: 700; 
            margin-bottom: 30px; 
            color: #143C6D; 
        }

        label { 
            font-size: 16px; 
            font-weight: 500; 
            margin-bottom: 5px; 
            display: block; 
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        textarea,
        select {
            width: 100%;
            padding: 14px 24px;
            background: #E5E7EB;
            border-radius: 30px;
            border: none;
            margin-bottom: 20px;
            font-size: 15px;
        }

        textarea { 
            border-radius: 20px; 
            height: 130px; 
            resize: none; 
        }

        .button { 
            display: flex; 
            justify-content: center; 
            gap: 20px; 
            margin-top: 20px; 
        }

        .btn-green, .btn-red {
            padding: 12px 40px; 
            border-radius: 25px; 
            font-size: 16px; 
            text-decoration: none;
            border: none; 
            color: white; 
            cursor: pointer;
        }

        .btn-green { background-color: #16A34A; }
        .btn-red { background-color: #B91C1C; }
        .btn-green:hover { background-color: #0f7a38; }
        .btn-red:hover { background-color: #8c1414; }

        .back {
            display: inline-block;
            margin: 20px 0;
            text-decoration: none;
            color: #555;
            font-size: 16px;
        }

        .form-row { margin-bottom: 20px; }

    </style>
</head>

<body>
<div class="main">

    <div class="header">
        <h1>Tambah Lowongan</h1>

        <?php
        // Gunakan foto profil dari perusahaan
        $profile_photo = !empty($company['photo']) ? $company['photo'] : "assets/default-profile.png";
        ?>

        <a href="index.php?page=profil">
            <img src="<?= $profile_photo ?>" class="profile-icon" alt="Foto Profil">
        </a>
    </div>

    <a href="index.php?page=company-lowongan" class="back">← Kembali</a>

    <div class="form-box">
        <h2>Tambah Lowongan Pekerjaan</h2>

        <form action="index.php?page=store-lowongan" method="POST" enctype="multipart/form-data">

            <label>Posisi Pekerjaan :</label>
            <input type="text" name="posisi" required>

            <label>Deskripsi Pekerjaan :</label>
            <textarea name="deskripsi" required></textarea>

            <label>Kualifikasi yang Dibutuhkan :</label>
            <textarea name="kualifikasi" required></textarea>

            <div class="form-row">
                <label>Tipe Pekerjaan :</label>
                <select name="tipe" required>
                    <option value="Full-time">Full-time</option>
                    <option value="Part-time">Part-time</option>
                    <option value="Internship">Internship</option>
                    <option value="Freelance">Freelance</option>
                </select>
            </div>

            <label>Gaji :</label>
            <input type="text" name="gaji" required>

            <label>Lokasi :</label>
            <input type="text" name="lokasi" required>

            <label>Kontak Narahubung :</label>
            <input type="text" name="kontak" required>

            <label>Batas Lamaran :</label>
            <input type="date" name="batas" required>

            <div class="button">
                <button type="submit" class="btn-green">Simpan</button>
                <a href="index.php?page=daftar-lowongan" class="btn-red">Batal</a>
            </div>

        </form>
    </div>

</div>
</body>
</html>
