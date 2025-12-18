<?php include "views/template/sidebar_prs.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil</title>

    <style>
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

        .back-link {
            text-decoration: none;
            color: #1f3558;
            font-size: 14px;
        }

        .profile-wrapper {
            display: flex;
            justify-content: center;
            width: 100%;
            margin-top: 100px;
        }

        .profile-card {
            background: #ffffff;
            width: 650px;
            padding: 35px 40px;
            border-radius: 18px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .profile-top {
            text-align: center;
        }

        .profile-photo {
            width: 95px;
            height: 95px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e5e5e5;
        }

        .profile-name {
            margin-top: 12px;
            color: #1f3558;
            font-size: 22px;
            font-weight: 600;
        }

        .divider {
            margin: 20px 0;
            border: none;
            height: 1px;
            background: #e0e0e0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 25px;
            font-size: 20px;
            font-weight: 600;
            color: #1f3558;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            font-size: 14px;
            margin-bottom: 6px;
            display: block;
            color: #444;
        }

        .form-group input[type="text"],
        .form-group input[type="email"] {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
            background: #f3f3f3;
        }

        .form-group input[type="file"] {
            padding: 8px;
            width: 100%;
        }

        .update-btn {
            width: 100%;
            margin-top: 15px;
            padding: 14px;
            border: none;
            background: #1f3558;
            color: white;
            font-size: 15px;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.2s;
        }

        .update-btn:hover {
            background: #162742;
        }

                .back {
            text-decoration: none;
            color: #666;
            display: inline-block;
            margin-bottom: 10px;
            font-size : 16px;
        }

    </style>
</head>

<body>

<div class="main">

    <div class="header">
            <h1>Profil Saya</h1>
        </div>

    <div class="profile-wrapper">

        <div class="profile-card">

            <div class="profile-top">
                <img 
                    src="<?= $userData['photo'] ? $userData['photo'] : 'assets/default_profile.png' ?>" 
                    class="profile-photo"
                    alt="Foto Profil"
                >
            </div>

            <hr class="divider">

            <form action="index.php?page=update-photo" method="POST" enctype="multipart/form-data">

                <div class="form-group">
                    <label>Nama :</label>
                    <input type="text" value="<?= htmlspecialchars($userData['nama']) ?>" readonly>
                </div>

                <div class="form-group">
                    <label>Email :</label>
                    <input type="email" value="<?= htmlspecialchars($userData['email']) ?>" readonly>
                </div>

                <div class="form-group">
                    <label>Role :</label>
                    <input type="text" value="<?= htmlspecialchars($userData['role']) ?>" readonly>
                </div>

                <div class="form-group">
                    <label>Foto Profil Baru :</label>
                    <input type="file" name="photo" accept="image/*">
                </div>

                <button type="submit" class="update-btn">Perbarui Foto</button>

            </form>

        </div>

    </div>
</div>

</body>
</html>
