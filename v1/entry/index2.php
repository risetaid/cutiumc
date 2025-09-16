<?php
session_start();

// Jika user belum login, redirect ke halaman login
if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

$namalengkap = $_SESSION['namalengkap'] ?? 'User';
$priviledge = $_SESSION['priviledge'] ?? 0;
$priviledge_text = '';

switch ($priviledge) {
    case 0:
        $priviledge_text = 'Staff';
        break;
    case 1:
        $priviledge_text = 'Supervisor';
        break;
    case 2:
        $priviledge_text = 'HRD';
        break;
    case 3:
        $priviledge_text = 'Admin';
        break;
    default:
        $priviledge_text = 'Unknown';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Manajemen Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
            color: white;
        }
        .sidebar-logo {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-logo img {
            max-width: 120px;
        }
        .nav-link {
            color: rgba(255, 255, 255, 0.7);
            padding: 12px 20px;
            border-radius: 0;
        }
        .nav-link:hover, .nav-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
        }
        .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        .content {
            padding: 20px;
        }
        .page-title {
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #dee2e6;
        }
        .dashboard-card {
            border-radius: 5px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            margin-bottom: 20px;
            height: 100%;
        }
        .dashboard-card-body {
            padding: 20px;
        }
        .dashboard-icon {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #0d6efd;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="sidebar-logo">
                    <img src="images/logo.png" alt="Logo UMC" onerror="this.src='https://via.placeholder.com/120x120?text=UMC'">
                </div>
                <div class="position-sticky">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="index.php">
                                <i class="bi bi-speedometer2"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="bi bi-person"></i>
                                Profile
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="bi bi-calendar-check"></i>
                                Cuti
                            </a>
                        </li>
                        <?php if ($priviledge >= 1): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="bi bi-clipboard-check"></i>
                                Approval
                            </a>
                        </li>
                        <?php endif; ?>
                        <?php if ($priviledge >= 2): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="edit_status_masal.php">
                                <i class="bi bi-people"></i>
                                Edit Status Pegawai
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="edit_data_pegawai.php">
                                <i class="bi bi-pencil-square"></i>
                                Edit Data Pegawai
                            </a>
                        </li>
                        <?php endif; ?>
                        <?php if ($priviledge >= 3): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="bi bi-gear"></i>
                                Pengaturan Sistem
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">
                                <i class="bi bi-box-arrow-right"></i>
                                Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 ms-sm-auto col-lg-10 content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center page-title">
                    <h2>Dashboard</h2>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle"></i>
                                <?php echo htmlspecialchars($namalengkap); ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><span class="dropdown-item-text">Role: <?php echo $priviledge_text; ?></span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#">Profile</a></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="card dashboard-card">
                            <div class="dashboard-card-body">
                                <div class="text-center">
                                    <i class="bi bi-calendar-check dashboard-icon"></i>
                                    <h5 class="card-title">Sisa Cuti</h5>
                                    <p class="card-text fs-4">120 jam</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card dashboard-card">
                            <div class="dashboard-card-body">
                                <div class="text-center">
                                    <i class="bi bi-calendar-date dashboard-icon"></i>
                                    <h5 class="card-title">Cuti Digunakan</h5>
                                    <p class="card-text fs-4">24 jam</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card dashboard-card">
                            <div class="dashboard-card-body">
                                <div class="text-center">
                                    <i class="bi bi-clock-history dashboard-icon"></i>
                                    <h5 class="card-title">Persetujuan</h5>
                                    <p class="card-text fs-4">0 menunggu</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card dashboard-card">
                            <div class="card-header">
                                <h5 class="mb-0">Riwayat Cuti Terakhir</h5>
                            </div>
                            <div class="dashboard-card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Jenis</th>
                                                <th>Durasi</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>10 Mar 2025</td>
                                                <td>Tahunan</td>
                                                <td>8 jam</td>
                                                <td><span class="badge bg-success">Disetujui</span></td>
                                            </tr>
                                            <tr>
                                                <td>15 Feb 2025</td>
                                                <td>Sakit</td>
                                                <td>16 jam</td>
                                                <td><span class="badge bg-success">Disetujui</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card dashboard-card">
                            <div class="card-header">
                                <h5 class="mb-0">Pengumuman</h5>
                            </div>
                            <div class="dashboard-card-body">
                                <div class="alert alert-info">
                                    <h6 class="alert-heading">Libur Paskah 2025</h6>
                                    <p>Untuk seluruh pegawai, libur Paskah jatuh pada tanggal 18-21 April 2025. Pengajuan cuti di sekitar tanggal tersebut harap dilakukan lebih awal.</p>
                                    <small class="text-muted">Dipublikasikan: 1 Maret 2025</small>
                                </div>
                                <div class="alert alert-warning">
                                    <h6 class="alert-heading">Pembaruan Sistem</h6>
                                    <p>Sistem manajemen kepegawaian akan diperbarui pada tanggal 15 Maret 2025. Akan ada beberapa fitur baru yang ditambahkan.</p>
                                    <small class="text-muted">Dipublikasikan: 5 Maret 2025</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>