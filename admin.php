<?php
require_once 'config.php';
cekAdmin();

/**
 * Menghapus file gambar produk secara aman dari folder uploads.
 */
function hapusFileGambar(?string $namaFile): void
{
    if (empty($namaFile)) {
        return;
    }

    $lokasi = __DIR__ . '/assets/uploads/' . basename($namaFile);

    if (is_file($lokasi)) {
        @unlink($lokasi);
    }
}

// ==========================================
// PROSES HAPUS PRODUK
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;

    if ($id > 0) {
        $stmt = $pdo->prepare('SELECT gambar FROM produk WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $produk = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($produk) {
            $deleteStmt = $pdo->prepare('DELETE FROM produk WHERE id = :id');
            $deleteStmt->execute([':id' => $id]);

            hapusFileGambar($produk['gambar'] ?? null);

            header('Location: admin.php?status=hapus');
            exit;
        }
    }

    header('Location: admin.php?status=gagal');
    exit;
}

// ==========================================
// AMBIL DATA PRODUK & KONFIGURASI SWEETALERT
// ==========================================
$stmt = $pdo->query('SELECT * FROM produk ORDER BY id DESC');
$daftarBuah = $stmt->fetchAll(PDO::FETCH_ASSOC);

$swalConfig = [
    'tambah' => [
        'icon'  => 'success',
        'title' => 'Berhasil!',
        'text'  => 'Buah berhasil ditambahkan.',
        'color' => '#198754',
    ],
    'update' => [
        'icon'  => 'success',
        'title' => 'Berhasil!',
        'text'  => 'Data buah berhasil diperbarui.',
        'color' => '#198754',
    ],
    'hapus' => [
        'icon'  => 'success',
        'title' => 'Terhapus!',
        'text'  => 'Buah berhasil dihapus.',
        'color' => '#198754',
    ],
    'gagal' => [
        'icon'  => 'error',
        'title' => 'Gagal!',
        'text'  => 'Data buah tidak ditemukan.',
        'color' => '#dc3545',
    ],
];

$status = $_GET['status'] ?? '';
$usernameAdmin = $_SESSION['admin_username'] ?? 'Admin';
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

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container py-2">
            <a class="navbar-brand fw-bold brand" href="index.php">
                <span class="brand-mark"></span> Kebun<span>Segar</span>
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarAdmin"
                aria-controls="navbarAdmin"
                aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarAdmin">
                <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3 pt-3 pt-lg-0">
                    <span class="nav-link text-secondary">
                        Halo, <?php echo e($usernameAdmin); ?>
                    </span>
                    <a class="btn btn-outline-secondary btn-sm px-3" href="index.php">
                        Lihat Katalog
                    </a>
                    <a class="btn btn-green btn-sm px-3 link-logout" href="logout.php">
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main class="container py-5 flex-grow-1">

        <!-- HEADER HALAMAN -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <span class="eyebrow">HALAMAN PENGELOLA</span>
                <h1 class="page-title mt-2 mb-1">Dashboard Admin</h1>
                <p class="text-secondary mb-0">Kelola produk buah yang tersedia di katalog.</p>
            </div>

            <a href="formBuah.php" class="btn btn-green px-4">
                + Tambah Buah
            </a>
        </div>

        <!-- DAFTAR PRODUK -->
        <section class="card admin-card border-0">
            <div class="card-body p-4">

                <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 mb-3">
                    <div>
                        <h2 class="h4 fw-bold mb-1">Daftar Produk</h2>
                        <p class="text-secondary mb-0">Daftar buah yang sudah tersimpan di database.</p>
                    </div>

                    <span class="badge rounded-pill text-bg-light align-self-start px-3 py-2">
                        <?php echo count($daftarBuah); ?> produk
                    </span>
                </div>

                <!-- TABEL PRODUK -->
                <?php if (!empty($daftarBuah)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Gambar</th>
                                    <th scope="col">Nama Buah</th>
                                    <th scope="col">Harga</th>
                                    <th scope="col">Deskripsi</th>
                                    <th scope="col" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($daftarBuah as $buah): ?>
                                    <?php
                                    $idBuah     = (int) $buah['id'];
                                    $namaBuah   = (string) $buah['nama_buah'];
                                    $hargaBuah  = number_format((float) $buah['harga'], 0, ',', '.');
                                    $deskripsi  = (string) $buah['deskripsi'];
                                    $namaGambar = basename((string) ($buah['gambar'] ?? ''));
                                    $pathGambar = __DIR__ . '/assets/uploads/' . $namaGambar;
                                    $adaGambar  = $namaGambar !== '' && is_file($pathGambar);
                                    ?>
                                    <tr>
                                        <td>
                                            <?php if ($adaGambar): ?>
                                                <img
                                                    class="table-image"
                                                    src="assets/uploads/<?php echo e($namaGambar); ?>"
                                                    alt="<?php echo e($namaBuah); ?>">
                                            <?php else: ?>
                                                <span class="table-placeholder">🍃</span>
                                            <?php endif; ?>
                                        </td>

                                        <td class="fw-semibold">
                                            <?php echo e($namaBuah); ?>
                                        </td>

                                        <td class="text-nowrap">
                                            Rp <?php echo $hargaBuah; ?>
                                        </td>

                                        <td class="description-cell">
                                            <?php echo e($deskripsi); ?>
                                        </td>

                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a
                                                    href="formBuah.php?edit=<?php echo $idBuah; ?>"
                                                    class="btn btn-warning btn-sm">
                                                    Edit
                                                </a>

                                                <form
                                                    action="admin.php"
                                                    method="POST"
                                                    class="form-hapus"
                                                    data-nama="<?php echo e($namaBuah); ?>">
                                                    <input type="hidden" name="aksi" value="hapus">
                                                    <input type="hidden" name="id" value="<?php echo $idBuah; ?>">
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state text-center py-5">
                        <div class="empty-icon">🍐</div>
                        <p class="text-secondary mb-0">Belum ada produk yang ditambahkan.</p>
                    </div>
                <?php endif; ?>

            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="site-footer py-4 mt-auto">
        <div class="container text-center">
            <p class="mb-0">© <?php echo date('Y'); ?> KebunSegar. Halaman admin.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php if (isset($swalConfig[$status])): ?>
        <script>
            Swal.fire({
                icon: <?php echo json_encode($swalConfig[$status]['icon']); ?>,
                title: <?php echo json_encode($swalConfig[$status]['title']); ?>,
                text: <?php echo json_encode($swalConfig[$status]['text']); ?>,
                confirmButtonColor: <?php echo json_encode($swalConfig[$status]['color']); ?>
            });
        </script>
    <?php endif; ?>

    <script>
        document.querySelectorAll('.form-hapus').forEach((form) => {
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                const namaBuah = form.dataset.nama || 'produk ini';

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: `Buah "${namaBuah}" beserta gambarnya akan dihapus permanen.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
    <script>
        document.querySelectorAll('.link-logout').forEach((link) => {
            link.addEventListener('click', function(event) {
                event.preventDefault();
                const targetUrl = this.getAttribute('href');

                Swal.fire({
                    title: 'Yakin ingin logout?',
                    text: 'Sesi admin kamu akan diakhiri.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#198754',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, logout',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = targetUrl;
                    }
                });
            });
        });
    </script>
</body>

</html>