<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - <?= $biodata['nama']; ?></title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- ICONS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
            scroll-behavior: smooth;
        }
        .header {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            padding: 40px 20px;
            border-radius: 20px;
            text-align: center;
        }
        .profile-img {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            cursor: pointer;
            transition: 0.2s;
        }
        .profile-img:hover {
            transform: scale(1.05);
        }
        .modal-img {
            width: 100%;
            border-radius: 12px;
        }
        .card-custom {
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 18px rgba(0,0,0,0.08);
        }
        h4 {
            font-weight: 600;
        }
        footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<!-- NAVBAR HEADER -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
    <div class="container">

        <!-- Nama kiri -->
        <a class="navbar-brand fw-bold" href="#top">Abyzar</a>

        <!-- Toggle (HP) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu kanan -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#pendidikan">Pendidikan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#pengalaman">Pengalaman</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#skill">Keahlian</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#kontak">Kontak</a>
                </li>
            </ul>
        </div>

    </div>
</nav>

<div class="container py-5">

    <!-- HEADER -->
    <div id="top" class="header mb-5">

        <!-- FOTO PROFIL -->
        <img 
            src="<?= base_url('img/profile.jpg'); ?>" 
            class="profile-img mb-3"
            alt="Foto Profil"
            data-bs-toggle="modal" 
            data-bs-target="#fotoModal"
        >

        <h2 class="fw-bold"><?= $biodata['nama']; ?></h2>
        <p class="mb-1"><i class="bi bi-geo-alt"></i> <?= $biodata['alamat']; ?></p>
        <p class="mb-1"><i class="bi bi-envelope"></i> <?= $biodata['email']; ?></p>
        <p class="mb-1"><i class="bi bi-telephone"></i> <?= $biodata['telepon']; ?></p>

        <p class="mt-3">
            <?= $biodata['deskripsi']; ?>
        </p>

    </div>

    <!-- MODAL FOTO -->
    <div class="modal fade" id="fotoModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-dark">
                <div class="modal-body p-0">
                    <img src="<?= base_url('img/profile.jpg'); ?>" class="modal-img" alt="Foto Besar">
                </div>
                <div class="text-center py-2">
                    <button class="btn btn-light btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- PENDIDIKAN -->
    <div id="pendidikan" class="card card-custom p-4 mb-4">
        <h4><i class="bi bi-mortarboard"></i> Riwayat Pendidikan</h4>
        <hr>
        <?php foreach ($pendidikan as $p): ?>
            <div class="mb-2">
                <strong><?= $p['jenjang']; ?></strong>
                <br>
                <?= $p['nama_sekolah']; ?> (<?= $p['tahun']; ?>)
            </div>
        <?php endforeach; ?>
    </div>

    <!-- PENGALAMAN -->
    <div id="pengalaman" class="card card-custom p-4 mb-4">
        <h4><i class="bi bi-people"></i> Pengalaman Organisasi</h4>
        <hr>
        <?php foreach ($pengalaman as $pg): ?>
            <div class="mb-2">
                <strong><?= $pg['nama']; ?></strong>
                <br>
                <span class="text-secondary"><?= $pg['tahun']; ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- SKILL -->
    <div id="skill" class="card card-custom p-4 mb-4">
        <h4><i class="bi bi-lightning-charge"></i> Keahlian</h4>
        <hr>
        <ul class="mb-0">
            <?php foreach ($skill as $s): ?>
                <li><?= $s['skill']; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

</div>

<!-- FOOTER -->
<footer id="kontak" class="bg-dark text-white py-4">
    <div class="container">

        <h4><i class="bi bi-person-lines-fill"></i> Kontak Saya</h4>
        <hr style="border-color: white;">

        <div class="d-flex flex-column gap-2">

            <!-- Instagram -->
            <a href="https://www.instagram.com/byzargfri/" 
               target="_blank" 
               class="text-decoration-none text-white">
                <i class="bi bi-instagram me-2" style="font-size: 1.3rem; color:#e1306c;"></i>
                @byzargfri
            </a>

            <!-- GitHub -->
            <a href="https://github.com/brobijar2k5" 
               target="_blank" 
               class="text-decoration-none text-white">
                <i class="bi bi-github me-2" style="font-size: 1.3rem;"></i>
                github.com/brobijar2k5
            </a>

            <!-- Email -->
            <a href="mailto:pabyzarghifari@gmail.com" 
               class="text-decoration-none text-white">
                <i class="bi bi-envelope-at me-2" style="font-size: 1.3rem;"></i>
                pabyzarghifari@gmail.com
            </a>

            <!-- Telepon -->
            <a href="https://wa.me/6281387341036" 
               target="_blank" 
               class="text-decoration-none text-white">
                <i class="bi bi-telephone-fill me-2" style="font-size: 1.3rem; color:lightgreen;"></i>
                081387341036
            </a>

        </div>
    </div>
</footer>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
