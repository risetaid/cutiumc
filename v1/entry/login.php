<?php
session_start();
require_once 'DatabaseHelper.php';

$error = '';

// Jika user sudah login, redirect ke halaman utama
if (isset($_SESSION['username']) && !empty($_SESSION['username'])) {
    // Redirect berdasarkan priviledge
    if ($_SESSION['priviledge'] >= 2) {
        header('Location: edit_data_pegawai.php');
    } else {
        header('Location: index.php'); // Redirect to dashboard or another page for non-admins
    }
    exit;
}

// Jika form login disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = "Username dan password harus diisi";
    } else {
        $conn = DatabaseHelper::getConnection();
        
        if ($conn) {
            // Enkripsi password menggunakan md5 (sesuai dengan yang ada di database)
            $encrypted_password = md5($password);
            
            // Cari user dengan username dan password yang cocok
            $stmt = $conn->prepare("SELECT username, namalengkap, priviledge, nip FROM employee WHERE username = ? AND password = ? AND priviledge <> -1");
            
            if ($stmt) {
                $stmt->bind_param("ss", $username, $encrypted_password);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows === 1) {
                    $user = $result->fetch_assoc();
                    
                    // Set session variables
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['namalengkap'] = $user['namalengkap'];
                    $_SESSION['priviledge'] = $user['priviledge'];
                    $_SESSION['nip'] = $user['nip'];
                    
                    // Redirect berdasarkan priviledge
                    if ($user['priviledge'] >= 2) {
                        header('Location: edit_status_masal.php');
                    } else {
                        header('Location: index.php'); // Redirect to dashboard or another page for non-admins
                    }
                    exit;
                } else {
                    $error = "Username atau password salah";
                }
                
                $stmt->close();
            } else {
                $error = "Error: " . $conn->error;
            }
        } else {
            $error = "Koneksi database gagal";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Manajemen Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .login-container {
            max-width: 400px;
            margin: 100px auto;
        }
        .login-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-logo img {
            max-width: 150px;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        .card-header {
            border-radius: 10px 10px 0 0 !important;
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 1.5rem;
        }
        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
            width: 100%;
            padding: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container login-container">
        <div class="login-logo">
            <img src="images/logo.png" alt="Logo UMC" onerror="this.src='https://via.placeholder.com/150x150?text=UMC'">
        </div>
        
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Login Sistem</h4>
            </div>
            <div class="card-body p-4">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="post" action="">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username / NIP</label>
                        <input type="text" class="form-control" id="username" name="username" required autofocus>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">Login</button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center text-muted py-3">
                Sistem Manajemen Pegawai Universitas Ma Chung
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>