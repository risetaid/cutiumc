<?php
// Pastikan hanya admin yang bisa mengakses halaman ini
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: admin.php');
    exit;
}
// if (!isset($_SESSION['username']) || $_SESSION['priviledge'] < 2) {
    // Redirect ke halaman login jika bukan admin
    

require_once 'DatabaseHelper.php';

$message = '';
$error = '';
$employees = [];

// Definisikan opsi priviledge
$priviledge_options = [
    0 => 'Staff',
    1 => 'Supervisor',
    2 => 'HRD',
    3 => 'Admin'
];

// Definisikan opsi status
$status_options = [
    'dosen' => 'Dosen',
    'dosen_jabatan' => 'Dosen dengan Jabatan',
    'tendik' => 'Tenaga Kependidikan'
];



// Ambil data pegawai aktif
$conn = DatabaseHelper::getConnection();
if ($conn) {
    $query = "SELECT nip, namalengkap, posisi, departemen, priviledge, status, tanggalmasuk, email, sisacuti FROM employee WHERE priviledge <> -1 ORDER BY namalengkap";
    $result = $conn->query($query);
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $employees[] = $row;
        }
    } else {
        $error = "Error: " . $conn->error;
    }
} else {
    $error = "Koneksi database gagal.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .status-badge {
            font-size: 0.8em;
            padding: 0.25em 0.5em;
            border-radius: 0.25em;
        }
        .status-dosen {
            background-color: #d1e7dd;
            color: #0f5132;
        }
        .status-dosen_jabatan {
            background-color: #cff4fc;
            color: #055160;
        }
        .status-tendik {
            background-color: #f8d7da;
            color: #842029;
        }
        .filter-row {
            background-color: #f8f9fa;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .priviledge-0 {
            background-color: #e2e3e5;
            color: #41464b;
        }
        .priviledge-1 {
            background-color: #fff3cd;
            color: #664d03;
        }
        .priviledge-2 {
            background-color: #d1e7dd;
            color: #0f5132;
        }
        .priviledge-3 {
            background-color: #cfe2ff;
            color: #084298;
        }
        .dynamic-field-container {
            display: none;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Edit Data Pegawai</h1>
            <div>
                <span class="me-3">Selamat datang, <?php echo htmlspecialchars($_SESSION['namalengkap'] ?? 'User'); ?></span>
                <a href="index.php" class="btn btn-sm btn-outline-secondary me-2">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>
                <a href="edit_status_masal.php" class="btn btn-sm btn-outline-primary me-2">
                    <i class="bi bi-pencil-square"></i> Edit Status
                </a>
                <a href="logout.php" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="post" action="">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Edit Data Pegawai Masal</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="edit_field" class="form-label">Pilih Field yang Akan Diedit</label>
                            <select name="edit_field" id="edit_field" class="form-select" required>
                                <option value="">-- Pilih Field --</option>
                                <option value="namalengkap">Nama Lengkap</option>
                                <option value="posisi">Posisi</option>
                                <option value="departemen">Departemen</option>
                                <option value="priviledge">Level Akses</option>
                                <option value="status">Status</option>
                                <option value="tanggalmasuk">Tanggal Masuk</option>
                                <option value="email">Email</option>
                                <option value="sisacuti">Sisa Cuti (Menit)</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <!-- Container untuk input dinamis berdasarkan field yang dipilih -->
                            <div id="dynamic_field_container">
                                <!-- Text input for most fields -->
                                <div id="text_field_container" class="dynamic-field-container">
                                    <label for="new_value_text" class="form-label">Nilai Baru</label>
                                    <input type="text" name="new_value" id="new_value_text" class="form-control">
                                </div>
                                
                                <!-- Number input for sisacuti -->
                                <div id="number_field_container" class="dynamic-field-container">
                                    <label for="new_value_number" class="form-label">Sisa Cuti (dalam menit)</label>
                                    <input type="number" name="new_value" id="new_value_number" class="form-control" min="0">
                                </div>
                                
                                <!-- Date input for tanggalmasuk -->
                                <div id="date_field_container" class="dynamic-field-container">
                                    <label for="new_value_date" class="form-label">Tanggal Masuk</label>
                                    <input type="date" name="new_value" id="new_value_date" class="form-control">
                                </div>
                                
                                <!-- Select input for priviledge -->
                                <div id="priviledge_field_container" class="dynamic-field-container">
                                    <label for="new_value_priviledge" class="form-label">Level Akses</label>
                                    <select name="new_value" id="new_value_priviledge" class="form-select">
                                        <?php foreach ($priviledge_options as $value => $label): ?>
                                            <option value="<?php echo $value; ?>"><?php echo $label; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <!-- Select input for status -->
                                <div id="status_field_container" class="dynamic-field-container">
                                    <label for="new_value_status" class="form-label">Status</label>
                                    <select name="new_value" id="new_value_status" class="form-select">
                                        <?php foreach ($status_options as $value => $label): ?>
                                            <option value="<?php echo $value; ?>"><?php echo $label; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" name="submit" class="btn btn-primary w-100">
                                Update Data Terpilih
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Daftar Pegawai Aktif</h5>
                    <div>
                        <button type="button" class="btn btn-sm btn-light" id="selectAll">Pilih Semua</button>
                        <button type="button" class="btn btn-sm btn-light" id="deselectAll">Hapus Semua Pilihan</button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row filter-row">
                        <div class="col-md-3">
                            <input type="text" id="searchInput" class="form-control" placeholder="Cari nama atau NIP...">
                        </div>
                        <div class="col-md-3">
                            <select id="departmentFilter" class="form-select">
                                <option value="">Semua Departemen</option>
                                <?php
                                $departments = [];
                                foreach ($employees as $employee) {
                                    if (!in_array($employee['departemen'], $departments)) {
                                        $departments[] = $employee['departemen'];
                                    }
                                }
                                sort($departments);
                                foreach ($departments as $department) {
                                    echo "<option value=\"" . htmlspecialchars($department) . "\">" . htmlspecialchars($department) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select id="statusFilter" class="form-select">
                                <option value="">Semua Status</option>
                                <?php foreach ($status_options as $value => $label): ?>
                                    <option value="<?php echo $value; ?>"><?php echo $label; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select id="priviledgeFilter" class="form-select">
                                <option value="">Semua Level Akses</option>
                                <?php foreach ($priviledge_options as $value => $label): ?>
                                    <option value="<?php echo $value; ?>"><?php echo $label; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th width="50">Pilih</th>
                                    <th>NIP</th>
                                    <th>Nama Lengkap</th>
                                    <th>Posisi</th>
                                    <th>Departemen</th>
                                    <th>Level Akses</th>
                                    <th>Status</th>
                                    <th>Tanggal Masuk</th>
                                    <th>Email</th>
                                    <th>Sisa Cuti</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($employees) > 0): ?>
                                    <?php foreach ($employees as $employee): ?>
                                        <tr class="employee-row" 
                                            data-department="<?php echo htmlspecialchars($employee['departemen']); ?>" 
                                            data-status="<?php echo htmlspecialchars($employee['status']); ?>"
                                            data-priviledge="<?php echo htmlspecialchars($employee['priviledge']); ?>"
                                            data-name="<?php echo htmlspecialchars($employee['namalengkap']); ?>"
                                            data-nip="<?php echo htmlspecialchars($employee['nip']); ?>">
                                            <td>
                                                <input type="checkbox" name="selected_employees[]" value="<?php echo htmlspecialchars($employee['nip']); ?>" class="form-check-input employee-checkbox">
                                            </td>
                                            <td><?php echo htmlspecialchars($employee['nip']); ?></td>
                                            <td><?php echo htmlspecialchars($employee['namalengkap']); ?></td>
                                            <td><?php echo htmlspecialchars($employee['posisi']); ?></td>
                                            <td><?php echo htmlspecialchars($employee['departemen']); ?></td>
                                            <td>
                                                <span class="status-badge priviledge-<?php echo htmlspecialchars($employee['priviledge']); ?>">
                                                    <?php echo isset($priviledge_options[$employee['priviledge']]) ? $priviledge_options[$employee['priviledge']] : 'Unknown'; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="status-badge status-<?php echo htmlspecialchars($employee['status']); ?>">
                                                    <?php echo isset($status_options[$employee['status']]) ? $status_options[$employee['status']] : 'Unknown'; ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($employee['tanggalmasuk']); ?></td>
                                            <td><?php echo htmlspecialchars($employee['email']); ?></td>
                                            <td><?php echo htmlspecialchars($employee['sisacuti']); ?> menit</td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="10" class="text-center">Tidak ada data pegawai.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        <p class="text-muted">Jumlah pegawai: <span id="employeeCount"><?php echo count($employees); ?></span></p>
                        <p class="text-muted">Jumlah terpilih: <span id="selectedCount">0</span></p>
                    </div>
                </div>
            </div>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Select/deselect all
            document.getElementById('selectAll').addEventListener('click', function() {
                const checkboxes = document.querySelectorAll('.employee-checkbox:not(:disabled)');
                checkboxes.forEach(checkbox => {
                    if (checkbox.closest('tr').style.display !== 'none') {
                        checkbox.checked = true;
                    }
                });
                updateSelectedCount();
            });
            
            document.getElementById('deselectAll').addEventListener('click', function() {
                const checkboxes = document.querySelectorAll('.employee-checkbox');
                checkboxes.forEach(checkbox => checkbox.checked = false);
                updateSelectedCount();
            });
            
            // Checkboxes change
            const checkboxes = document.querySelectorAll('.employee-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateSelectedCount);
            });
            
            // Filters
            document.getElementById('searchInput').addEventListener('input', filterRows);
            document.getElementById('departmentFilter').addEventListener('change', filterRows);
            document.getElementById('statusFilter').addEventListener('change', filterRows);
            document.getElementById('priviledgeFilter').addEventListener('change', filterRows);
            
            // Update selected count
            function updateSelectedCount() {
                const selectedCount = document.querySelectorAll('.employee-checkbox:checked').length;
                document.getElementById('selectedCount').textContent = selectedCount;
            }
            
            // Filter rows
            function filterRows() {
                const searchValue = document.getElementById('searchInput').value.toLowerCase();
                const departmentValue = document.getElementById('departmentFilter').value;
                const statusValue = document.getElementById('statusFilter').value;
                const priviledgeValue = document.getElementById('priviledgeFilter').value;
                
                const rows = document.querySelectorAll('.employee-row');
                let visibleCount = 0;
                
                rows.forEach(row => {
                    const name = row.getAttribute('data-name').toLowerCase();
                    const nip = row.getAttribute('data-nip').toLowerCase();
                    const department = row.getAttribute('data-department');
                    const status = row.getAttribute('data-status');
                    const priviledge = row.getAttribute('data-priviledge');
                    
                    const matchesSearch = name.includes(searchValue) || nip.includes(searchValue);
                    const matchesDepartment = !departmentValue || department === departmentValue;
                    const matchesStatus = !statusValue || status === statusValue;
                    const matchesPriviledge = !priviledgeValue || priviledge === priviledgeValue;
                    
                    if (matchesSearch && matchesDepartment && matchesStatus && matchesPriviledge) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });
                
                document.getElementById('employeeCount').textContent = visibleCount;
            }
            
            // Dynamic field selection
            document.getElementById('edit_field').addEventListener('change', function() {
                // Hide all input containers
                document.querySelectorAll('.dynamic-field-container').forEach(container => {
                    container.style.display = 'none';
                });
                
                // Show the appropriate input based on selected field
                const selectedField = this.value;
                
                if (selectedField === 'sisacuti') {
                    document.getElementById('number_field_container').style.display = 'block';
                } else if (selectedField === 'tanggalmasuk') {
                    document.getElementById('date_field_container').style.display = 'block';
                } else if (selectedField === 'priviledge') {
                    document.getElementById('priviledge_field_container').style.display = 'block';
                } else if (selectedField === 'status') {
                    document.getElementById('status_field_container').style.display = 'block';
                } else if (selectedField) {
                    document.getElementById('text_field_container').style.display = 'block';
                }
            });
        });
    </script>
</body>
</html>