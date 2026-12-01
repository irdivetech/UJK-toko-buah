<?php
require_once 'config.php';
cekAdmin();

$pesanError = '';

// Proses tambah produk ketika form dikirim.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaBuah = trim($_POST['nama_buah'] ?? '');
    $harga = trim($_POST['harga'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $namaFile = '';

    if ($namaBuah === '' || $harga === '' || $deskripsi === '') {
        $pesanError = 'Semua kolom wajib diisi.';
    } elseif (!is_numeric($harga) || (float) $harga < 0) {
        $pesanError = 'Harga harus berupa angka dan tidak boleh negatif.';
    } elseif (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
        $pesanError = 'Pilih gambar buah terlebih dahulu.';
    } elseif ($_FILES['gambar']['size'] > 2 * 1024 * 1024) {
        $pesanError = 'Ukuran gambar maksimal 2 MB.';
    } else {
        // Periksa tipe file berdasarkan MIME, bukan hanya nama file.
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES['gambar']['tmp_name']);
        $tipeDiizinkan = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($tipeDiizinkan[$mime])) {
            $pesanError = 'Format gambar harus JPG, PNG, atau WEBP.';
        } else {
            $namaFile = bin2hex(random_bytes(8)) . '.' . $tipeDiizinkan[$mime];
            $tujuan = __DIR__ . '/assets/uploads/' . $namaFile;

            if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $tujuan)) {
                $pesanError = 'Gambar gagal diunggah. Periksa folder assets/uploads.';
            }
        }
    }

    if ($pesanError === '') {
        $sql = 'INSERT INTO produk (nama_buah, harga, deskripsi, gambar) VALUES (:nama, :harga, :deskripsi, :gambar)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nama' => $namaBuah,
            ':harga' => $harga,
            ':deskripsi' => $deskripsi,
            ':gambar' => $namaFile
        ]);

        header('Location: admin.php?berhasil=1');
        exit;
    }
}

$stmt = $pdo->query('SELECT * FROM produk ORDER BY id DESC');
$daftarBuah = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | KebunSegar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container py-2">
            <a class="navbar-brand fw-bold brand" href="index.php"><span class="brand-mark"></span> Kebun<span>Segar</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin" aria-controls="navbarAdmin" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarAdmin">
                <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3 pt-3 pt-lg-0">
                    <span class="nav-link text-secondary">Halo, <?php echo e($_SESSION['admin_username']); ?></span>
                    <a class="btn btn-outline-secondary btn-sm px-3" href="index.php">Lihat Katalog</a>
                    <a class="btn btn-green btn-sm px-3" href="logout.php">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-5 flex-grow-1">
        <?php if (isset($_GET['berhasil'])): ?>
            <div class="alert alert-success" role="alert">Produk berhasil ditambahkan.</div>
        <?php endif; ?>

        <?php if ($pesanError !== ''): ?>
            <div class="alert alert-danger" role="alert"><?php echo e($pesanError); ?></div>
        <?php endif; ?>

        <section class="card admin-card border-0 mb-4">
            <div class="card-body p-4 p-lg-5">
                <div class="mb-4">
                    <h2 class="h4 fw-bold mb-1">Tambah Buah</h2>
                    <p class="text-secondary mb-0">Isi informasi buah di bawah ini.</p>
                </div>

                <form action="admin.php" method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="nama_buah" class="form-label fw-semibold">Nama Buah</label>
                            <input class="form-control" type="text" id="nama_buah" name="nama_buah" placeholder="Contoh: Apel Fuji" maxlength="100" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                            <input class="form-control" type="number" id="harga" name="harga" placeholder="Contoh: 25000" min="0" step="0.01" required>
                        </div>
                        <div class="col-12">
                            <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Tuliskan deskripsi singkat buah..." required></textarea>
                        </div>
                        <div class="col-12">
                            <label for="gambar" class="form-label fw-semibold">Gambar Buah</label>
                            <input class="form-control" type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp" required>
                            <div class="form-text">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                        </div>
                        <div class="col-12 pt-2">
                            <button class="btn btn-green px-4" type="submit">＋ Simpan Buah</button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <footer class="site-footer py-4 mt-auto">
        <div class="container text-center"><p class="mb-0">© <?php echo date('Y'); ?> KebunSegar. Halaman admin.</p></div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
