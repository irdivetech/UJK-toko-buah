<?php
require_once 'config.php';

// Jika admin sudah login, langsung arahkan ke dashboard.
if (!empty($_SESSION['admin_login'])) {
    header('Location: admin.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputUsername = trim($_POST['username'] ?? '');
    $inputPassword = $_POST['password'] ?? '';

    // Login statis untuk kebutuhan latihan/UJK.
    if ($inputUsername === 'admin' && $inputPassword === 'admin123') {
        session_regenerate_id(true);
        $_SESSION['admin_login'] = true;
        $_SESSION['admin_username'] = $inputUsername;
        header('Location: admin.php');
        exit;
    }

    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | KebunSegar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="w-100" style="max-width: 440px;">
            <!-- <a class="navbar-brand fw-bold brand d-block text-center mb-4" href="index.php"><span class="brand-mark">🍊</span> Kebun<span>Segar</span></a> -->
            <section class="card login-card border-0">
                <div class="card-body p-4 p-md-5">
                    <!-- <div class="login-icon mx-auto mb-3">🔐</div> -->
                    <div class="text-center mb-4">
                        <!-- <span class="eyebrow">AREA PENGELOLA</span> -->
                        <h1 class="h2 fw-bold mt-2 mb-2">Login Admin</h1>
                        <p class="text-secondary mb-0">Masuk untuk mengelola katalog buah.</p>
                    </div>

                    <?php if ($error !== ''): ?>
                        <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
                    <?php endif; ?>

                    <form action="login.php" method="POST">
                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold">Username</label>
                            <input class="form-control form-control-lg" type="text" id="username" name="username" placeholder="Masukkan username" required autocomplete="username">
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input class="form-control form-control-lg" type="password" id="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">
                        </div>
                        <button class="btn btn-green btn-lg w-100" type="submit">Masuk ke Dashboard</button>
                    </form>
                    <div class="text-center mt-4">
                        <a class="back-link" href="index.php">← Kembali ke katalog</a>
                    </div>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
