<?php
require_once 'config.php';
cekAdmin();

$pesanError = '';
$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT) ?: 0;
$modeEdit = false;

$dataForm = [
    'nama_buah' => '',
    'harga'     => '',
    'deskripsi' => '',
    'gambar'    => '',
];

// Ambil data lama jika sedang membuka mode edit
if ($editId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM produk WHERE id = :id');
    $stmt->execute([':id' => $editId]);
    $produkLama = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($produkLama) {
        $modeEdit = true;
        $dataForm = [
            'nama_buah' => (string) $produkLama['nama_buah'],
            'harga'     => (string) $produkLama['harga'],
            'deskripsi' => (string) $produkLama['deskripsi'],
            'gambar'    => (string) ($produkLama['gambar'] ?? ''),
        ];
    } else {
        header('Location: admin.php?status=gagal');
        exit;
    }
}

// Proses tambah atau edit produk saat form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postEditId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
    if ($postEditId > 0) {
        $editId = $postEditId;
        $modeEdit = true;
    }

    $namaBuah = trim($_POST['nama_buah'] ?? '');
    $harga = trim($_POST['harga'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $gambarLama = $dataForm['gambar'];
    $namaFile = $gambarLama;
    $uploadBaruTerjadi = false;

    // Pertahankan isian user bila terjadi error validasi
    $dataForm['nama_buah'] = $namaBuah;
    $dataForm['harga'] = $harga;
    $dataForm['deskripsi'] = $deskripsi;

    $adaFileDiunggah = isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE;

    if ($namaBuah === '' || $harga === '' || $deskripsi === '') {
        $pesanError = 'Semua kolom wajib diisi.';
    } elseif (!is_numeric($harga) || (float) $harga < 0) {
        $pesanError = 'Harga harus berupa angka dan tidak boleh negatif.';
    } elseif (!$modeEdit && !$adaFileDiunggah) {
        $pesanError = 'Pilih gambar buah terlebih dahulu.';
    } elseif ($adaFileDiunggah) {
        if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
            $pesanError = 'Terjadi kesalahan saat mengunggah gambar.';
        } elseif ($_FILES['gambar']['size'] > 2 * 1024 * 1024) {
            $pesanError = 'Ukuran gambar maksimal 2 MB.';
        } else {
            // Periksa tipe file berdasarkan MIME, bukan hanya nama file.
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['gambar']['tmp_name']);
            $tipeDiizinkan = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp',
            ];

            if (!isset($tipeDiizinkan[$mime])) {
                $pesanError = 'Format gambar harus JPG, PNG, atau WEBP.';
            } else {
                $namaFileBaru = bin2hex(random_bytes(8)) . '.' . $tipeDiizinkan[$mime];
                $tujuan = __DIR__ . '/assets/uploads/' . $namaFileBaru;

                if (move_uploaded_file($_FILES['gambar']['tmp_name'], $tujuan)) {
                    $namaFile = $namaFileBaru;
                    $uploadBaruTerjadi = true;
                } else {
                    $pesanError = 'Gambar gagal diunggah. Periksa folder assets/uploads.';
                }
            }
        }
    }

    if ($pesanError === '') {
        if ($modeEdit && $editId > 0) {
            $sql = 'UPDATE produk
                    SET nama_buah = :nama, harga = :harga, deskripsi = :deskripsi, gambar = :gambar
                    WHERE id = :id';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nama'      => $namaBuah,
                ':harga'     => $harga,
                ':deskripsi' => $deskripsi,
                ':gambar'    => $namaFile,
                ':id'        => $editId,
            ]);

            // Hapus file gambar lama jika ada gambar baru yang berhasil diunggah
            if ($uploadBaruTerjadi && $gambarLama !== '') {
                $lokasiLama = __DIR__ . '/assets/uploads/' . basename($gambarLama);
                if (is_file($lokasiLama)) {
                    @unlink($lokasiLama);
                }
            }

            header('Location: admin.php?status=update');
            exit;
        }

        $sql = 'INSERT INTO produk (nama_buah, harga, deskripsi, gambar)
                VALUES (:nama, :harga, :deskripsi, :gambar)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nama'      => $namaBuah,
            ':harga'     => $harga,
            ':deskripsi' => $deskripsi,
            ':gambar'    => $namaFile,
        ]);

        header('Location: admin.php?status=tambah');
        exit;
    }
}

$actionUrl = $modeEdit ? 'formBuah.php?edit=' . $editId : 'formBuah.php';
$namaGambarAman = basename($dataForm['gambar']);
$adaGambarPreview = $namaGambarAman !== '' && is_file(__DIR__ . '/assets/uploads/' . $namaGambarAman);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $modeEdit ? 'Edit Buah' : 'Tambah Buah'; ?> | KebunSegar</title>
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
                    <span class="nav-link text-secondary">Halo, <?php echo e($_SESSION['admin_username'] ?? 'Admin'); ?></span>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-5 flex-grow-1">
        <?php if ($pesanError !== ''): ?>
            <div class="alert alert-danger" role="alert"><?php echo e($pesanError); ?></div>
        <?php endif; ?>

        <section class="card admin-card border-0 mb-4">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
                    <div>
                        <h1 class="h4 fw-bold mb-1"><?php echo $modeEdit ? 'Edit Buah' : 'Tambah Buah'; ?></h1>
                        <p class="text-secondary mb-0">
                            <?php echo $modeEdit ? 'Perbarui informasi buah yang dipilih.' : 'Isi informasi buah di bawah ini.'; ?>
                        </p>
                    </div>
                    <a href="admin.php" class="btn btn-outline-secondary btn-sm">Batal</a>
                </div>

                <form action="<?php echo e($actionUrl); ?>" method="POST" enctype="multipart/form-data">
                    <?php if ($modeEdit): ?>
                        <input type="hidden" name="id" value="<?php echo $editId; ?>">
                    <?php endif; ?>

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="nama_buah" class="form-label fw-semibold">Nama Buah</label>
                            <input
                                class="form-control"
                                type="text"
                                id="nama_buah"
                                name="nama_buah"
                                value="<?php echo e($dataForm['nama_buah']); ?>"
                                placeholder="Contoh: Apel Fuji"
                                maxlength="100"
                                required
                            >
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                            <input
                                class="form-control"
                                type="number"
                                id="harga"
                                name="harga"
                                value="<?php echo e($dataForm['harga']); ?>"
                                placeholder="Contoh: 25000"
                                min="0"
                                step="0.01"
                                required
                            >
                        </div>

                        <div class="col-12">
                            <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                            <textarea
                                class="form-control"
                                id="deskripsi"
                                name="deskripsi"
                                rows="3"
                                placeholder="Tuliskan deskripsi singkat buah..."
                                required
                            ><?php echo e($dataForm['deskripsi']); ?></textarea>
                        </div>

                        <div class="col-12">
                            <label for="gambar" class="form-label fw-semibold">Gambar Buah</label>
                            <input
                                class="form-control"
                                type="file"
                                id="gambar"
                                name="gambar"
                                accept=".jpg,.jpeg,.png,.webp"
                                <?php echo $modeEdit ? '' : 'required'; ?>
                            >
                            <div class="form-text">
                                <?php if ($modeEdit): ?>
                                    Kosongkan jika tidak ingin mengganti gambar. Format JPG, PNG, atau WEBP (maksimal 2 MB).
                                <?php else: ?>
                                    Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                                <?php endif; ?>
                            </div>

                            <?php if ($adaGambarPreview): ?>
                                <div class="mt-3">
                                    <span class="d-block small text-secondary mb-1">Gambar saat ini:</span>
                                    <img
                                        src="assets/uploads/<?php echo e($namaGambarAman); ?>"
                                        alt="<?php echo e($dataForm['nama_buah']); ?>"
                                        class="table-image"
                                    >
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-12 pt-2">
                            <button class="btn btn-green px-4" type="submit">
                                <?php echo $modeEdit ? 'Simpan Perubahan' : '＋ Simpan Buah'; ?>
                            </button>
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