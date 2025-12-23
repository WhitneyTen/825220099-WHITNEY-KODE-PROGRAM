<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="/assets/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome bisa didownload local tapi agak banyak, biar cepat pakai CDN dulu -->
    <!-- <link href="/assets/icons/all.min.css" rel="stylesheet"> -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts - Inter -->
    <!-- <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"> -->
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <!-- Custom CSS -->
    <link href="/assets/css/custom.css" rel="stylesheet">
</head>

<body>
    <!-- Top Nav -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <button class="btn btn-outline-light me-2" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar" aria-expanded="false" aria-controls="sidebar">
                <i class="fa-solid fa-bars"></i>
            </button>
            <!-- Dropdown for user -->
            <div class="dropdown ms-auto">
                <button class="btn btn-outline-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user-circle me-1"></i> Halo, <?php
                                                                    // Ambil nama dari kandidat melalui karyawan
                                                                    $karyawanModel = model('App\Models\KaryawanModel');
                                                                    $karyawan = $karyawanModel->getKaryawanWithDetails(auth()->id());
                                                                    if ($karyawan) {
                                                                        $nama = trim(($karyawan['namadepan'] ?? '') . ' ' . ($karyawan['namabelakang'] ?? ''));
                                                                        echo !empty($nama) ? esc($nama) : 'User';
                                                                    } else {
                                                                        echo 'User';
                                                                    }
                                                                    ?>
                </button>
                <ul class="dropdown-menu" aria-labelledby="userDropdown">
                    <li><a class="dropdown-item" href="/logout" onclick="return confirm('Konfirmasi: Logout dari sistem?');"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="d-flex">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>

        <!-- Main Content -->
        <main class="flex-fill p-3" style="background: var(--ivory);">
            <?php echo $this->renderSection('content'); ?>
        </main>
    </div>

    <!-- jQuery (HARUS SEBELUM Bootstrap & Select2) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="/assets/js/bootstrap.bundle.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Page-specific scripts -->
    <?= $this->renderSection('scripts') ?>

</body>

</html>