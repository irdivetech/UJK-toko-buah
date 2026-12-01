<?php
require_once 'config.php';

$stmt = $pdo->query('SELECT * FROM produk ORDER BY id DESC');
$daftarBuah = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KebunSegar | Katalog Buah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container py-2">
            <a class="navbar-brand fw-bold brand" href="index.php"><span class="brand-mark"></span> Kebun<span>Segar</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUtama" aria-controls="navbarUtama" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarUtama">
                <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3 pt-3 pt-lg-0">
                    <a class="nav-link" href="#katalog">Katalog Buah</a>
                    <a class="btn btn-green btn-sm px-3" href="login.php">Login Admin</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <section class="hero-section">
            <div class="container py-5 py-lg-6">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">

                        <span class="eyebrow">
                            SEGAR • PILIHAN TERBAIK
                        </span>

                        <h1 class="hero-title mt-3">
                            Buah segar untuk<br>
                            <span>hari yang lebih sehat.</span>
                        </h1>

                        <p class="hero-text mt-3 mb-4 mx-auto">
                            Temukan berbagai pilihan buah segar dengan kualitas terbaik.
                            Pilih buah favoritmu dari katalog KebunSegar.
                        </p>

                        <a class="btn btn-green btn-lg" href="#katalog">
                            Lihat Katalog 
                        </a>

                    </div>
                </div>
            </div>
        </section>

        <section class="container py-5" id="katalog">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-4">
                <div>
                    <span class="eyebrow">PILIHAN HARI INI</span>
                    <h2 class="section-title mt-2 mb-0">Katalog Buah</h2>
                </div>
                <!-- <p class="text-secondary mb-1">Menampilkan <?php echo count($daftarBuah); ?> produk</p> -->
            </div>

            <?php if (count($daftarBuah) > 0): ?>
                <div class="row g-4">
                    <?php foreach ($daftarBuah as $buah): ?>
                        <div class="col-12 col-sm-6 col-lg-4">
                            <article class="card product-card h-100">
                                <?php if (!empty($buah['gambar']) && file_exists(__DIR__ . '/assets/uploads/' . $buah['gambar'])): ?>
                                    <img class="card-img-top product-image" src="assets/uploads/<?php echo e($buah['gambar']); ?>" alt="<?php echo e($buah['nama_buah']); ?>">
                                <?php else: ?>
                                    <div class="product-placeholder">🍃</div>
                                <?php endif; ?>
                                <div class="card-body d-flex flex-column p-4">
                                    <h3 class="card-title product-name"><?php echo e($buah['nama_buah']); ?></h3>
                                    <p class="card-text text-secondary product-description flex-grow-1"><?php echo e($buah['deskripsi']); ?></p>
                                    <p class="product-price mb-0">Rp <?php echo number_format((float) $buah['harga'], 0, ',', '.'); ?><span> / kg</span></p>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state text-center py-5 px-3">
                    <div class="empty-icon"></div>
                    <h3 class="h5 fw-bold mt-3">Belum ada buah</h3>
                    <p class="text-secondary mb-0">Produk yang ditambahkan admin akan tampil di halaman ini.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer class="site-footer py-4 mt-4">
        <div class="container text-center">
            <p class="mb-0">© <?php echo date('Y'); ?> KebunSegar. Katalog buah sederhana.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>