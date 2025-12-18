<?php include "views/template/sidebar_plm.php"; ?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: #f5f5f5;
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
        object-fit: cover;
        border: 2px solid #000;
        cursor: pointer;
    }

    .cards-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
        gap: 20px;
        margin-top: 40px;
    }

    .riwayat-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        text-align: center;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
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

    .posisi {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 6px;
        color: #143C6D;
    }

    .perusahaan {
        font-size: 14px;
        color: #666;
        margin-bottom: 12px;
    }

    .detail-btn {
        display: block;
        background-color: #2C5F8D;
        padding: 10px 20px;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-size: 14px;
        margin-top: 15px;
    }

    .empty {
        text-align: center;
        margin-top: 50px;
        font-size: 16px;
        color: #777;
    }
</style>

<div class="main">

    <div class="header">
        <h1>Riwayat Lamaran</h1>
        <a href="index.php?page=profil">
            <img src="<?= $_SESSION['photo'] ?? 'assets/uploads/default-profile.png' ?>" class="profile-icon">
        </a>
    </div>

    <div class="cards-container">

        <?php if (empty($data)): ?>
            <div class="empty">Belum ada riwayat lamaran.</div>
        <?php else: ?>

            <?php foreach ($data as $row): ?>
                <div class="riwayat-card">

                    <?php 
                    $logo = !empty($row['logo_perusahaan']) 
                            ? htmlspecialchars($row['logo_perusahaan']) 
                            : 'assets/uploads/default-company.png'; // tambahkan folder
                    ?>
                    <img src="<?= $logo ?>" class="company-logo"/>

                    <div class="posisi"><?= htmlspecialchars($row['posisi']) ?></div>

                    <div class="perusahaan"><?= htmlspecialchars($row['perusahaan']) ?></div>

                    <a href="index.php?page=detail-lamaran&id=<?= htmlspecialchars($row['id_lamaran']) ?>" 
                    class="detail-btn">
                        Detail
                    </a>

                </div>
            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</div>
