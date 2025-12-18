<?php include "views/template/sidebar_prs.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengumuman - Lokerin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { display: flex; background-color: #E5E7EB; }

        .main {
            flex: 1;
            margin-left: 250px;
            padding: 30px 40px;
            background-color: #f5f5f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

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
        textarea,
        select {
            width: 100%;
            padding: 14px 24px;
            background: #E5E7EB;
            border-radius: 20px;
            border: none;
            margin-bottom: 20px;
            font-size: 15px;
        }

        textarea { height: 140px; resize: none; }

        .back {
            display: inline-block;
            margin: 10px 0 25px 0;
            text-decoration: none;
            color: #555;
            font-size: 16px;
        }

        .button {
            display: flex;
            justify-content: center;
            gap: 20px;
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
    </style>
</head>

<body>

<div class="main">

    <div class="header">
        <h1>Pengumuman</h1>

        <a href="index.php?page=profil">
            <img src="<?= $_SESSION['photo'] ?? 'assets/default-profile.png' ?>" class="profile-icon">
        </a>
    </div>

    <a href="index.php?page=company-pengumuman" class="back">← Kembali</a>

    <div class="form-box">

        <h2>Form Tambah Pengumuman</h2>

        <form action="index.php?page=tambah-pengumuman-action" method="POST">
            <label>Judul Pengumuman :</label>
            <input type="text" name="judul" required>

            <label>Isi Pengumuman :</label>
            <textarea name="isi" required></textarea>

            <div class="button">
                <button type="submit" class="btn-green">Simpan</button>
                <a href="index.php?page=company-pengumuman" class="btn-red">Batal</a>
            </div>
        </form>


    </div>

</div>

</body>
</html>
