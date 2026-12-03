<?php
require_once 'config.php';

// Hapus seluruh data session, lalu kembali ke halaman katalog.
session_unset();
session_destroy();

header('Location: index.php?status=logout');
exit;