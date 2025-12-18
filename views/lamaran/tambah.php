<?php include "views/template/sidebar_plm.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Tambah Lamaran - Lokerin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            background-color: #E5E7EB;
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
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #2C5F8D;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            cursor: pointer;
        }

        .back {
            text-decoration: none;
            color: #555;
            font-size: 16px;
            margin-top: 10px;
            display: inline-block;
        }

        .job-header {
            display: flex;
            align-items: center;
            margin-bottom: 32px;
            font-size: 20px;
            margin-left: 240px;
        }

        .job-header img {
            width: 160px;
            height: 160px;
            margin-right: 60px;
            border-radius: 100%;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.3);
        }

        .job-header h2 {
            font-size: 22px;
            margin-bottom: 5px;
        }

        .job-header p {
            color: #777;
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
        input[type="file"] {
            width: 100%;
            padding: 14px 24px;
            background: #E5E7EB;
            border-radius: 30px;
            border: none;
            margin-bottom: 20px;
            font-size: 15px;
        }

        .button {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        .btn-green,
        .btn-red {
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

        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 9998;
            animation: fadeIn 0.3s ease;
        }

        .modal-box {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            border-radius: 20px;
            padding: 40px 50px;
            width: 500px;
            max-width: 90%;
            box-shadow: 0px 10px 40px rgba(0, 0, 0, 0.3);
            z-index: 9999;
            animation: slideDown 0.4s ease;
        }

        .modal-box.show {
            display: block;
        }

        .modal-overlay.show {
            display: block;
        }

        .modal-close {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 28px;
            font-weight: bold;
            color: #999;
            cursor: pointer;
            transition: 0.2s;
        }

        .modal-close:hover {
            color: #333;
        }

        .modal-icon {
            text-align: center;
            font-size: 70px;
            margin-bottom: 20px;
        }

        .modal-title {
            text-align: center;
            font-size: 26px;
            font-weight: 700;
            color: #16A34A;
            margin-bottom: 15px;
        }

        .modal-text {
            text-align: center;
            font-size: 15px;
            color: #555;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .modal-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .btn-modal {
            padding: 12px 30px;
            border-radius: 25px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-primary {
            background-color: #2C5F8D;
            color: white;
        }

        .btn-primary:hover {
            background-color: #1e4566;
        }

        .btn-secondary {
            background-color: #E5E7EB;
            color: #333;
        }

        .btn-secondary:hover {
            background-color: #d1d5db;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translate(-50%, -60%);
            }
            to {
                opacity: 1;
                transform: translate(-50%, -50%);
            }
        }
    </style>
</head>

<body>
    <div class="main">

        <div class="header">
            <h1>Dashboard</h1>
            <a href="profil.php">
                <img src="profile1.jpg" class="profile-icon">
            </a>
        </div>

        <a href="index.php?page=detail-lowongan&id=<?= $low['id'] ?>" class="back">← Kembali</a>

        <div class="job-header">
            <img src="<?= $low['logo'] ?>" alt="logo">
            <div>
                <h2><?= $low['perusahaan'] ?></h2>
                <p><?= $low['posisi'] ?></p>
            </div>
        </div>

        <div class="form-box">
            <h2>Tambah Lamaran</h2>

            <form id="lamaranForm" action="index.php?page=store-lamaran" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id_lowongan" value="<?= $low['id'] ?>">

                <label>Nama Lengkap :</label>
                <input type="text" name="nama">

                <label>Tempat, Tanggal Lahir :</label>
                <input type="text" name="ttl">

                <label>Jenis Kelamin:</label>
                <input type="text" name="jenis_kelamin">

                <label>Alamat :</label>
                <input type="text" name="alamat">

                <label>Curriculum Vitae :</label>
                <input type="file" name="cv">

                <label>Dokumen :</label>
                <input type="file" name="dokumen">

                <div class="button">
                    <button type="submit" class="btn-green">Kirim</button>
                    <a href="index.php?page=detail-lowongan&id=<?= $low['id'] ?>" class="btn-red">Batal</a>
                </div>

            </form>
        </div>

    </div>

    <div class="modal-overlay" id="modalOverlay"></div>
    
    <div class="modal-box" id="successModal">
        <span class="modal-close" id="closeModal">&times;</span>
        
        <div class="modal-icon">✅</div>
        
        <h2 class="modal-title">Lamaran Berhasil Dikirim!</h2>
        
        <p class="modal-text">
            Selamat! Lamaran Anda telah berhasil terkirim. <br>
            Jangan lupa cek <strong>menu Pengumuman</strong> secara berkala untuk info terbaru dari perusahaan.
        </p>

        <div class="modal-buttons">
            <a href="index.php?page=pengumuman" class="btn-modal btn-primary">
                Cek Pengumuman
            </a>
            <button class="btn-modal btn-secondary" id="closeModalBtn">
                Tutup
            </button>
        </div>
    </div>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('success') === '1') {
            showModal();
        }

        // Function untuk show modal
        function showModal() {
            document.getElementById('modalOverlay').classList.add('show');
            document.getElementById('successModal').classList.add('show');
        }

        // Function untuk close modal
        function closeModal() {
            document.getElementById('modalOverlay').classList.remove('show');
            document.getElementById('successModal').classList.remove('show');
            
            // Remove parameter success dari URL
            const url = new URL(window.location);
            url.searchParams.delete('success');
            window.history.replaceState({}, '', url);
        }

        // Event listeners untuk close modal
        document.getElementById('closeModal').addEventListener('click', closeModal);
        document.getElementById('closeModalBtn').addEventListener('click', closeModal);
        document.getElementById('modalOverlay').addEventListener('click', closeModal);

        // Close modal dengan ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });
    </script>

</body>
</html>