<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../includes/functions.php';
    $nama_user = cleanInput($_POST['nama_user']);
    $password = $_POST['password'];
    
    $user = verifyLogin($nama_user, $password);
    
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama_user'] = $user['nama_user'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['login_time'] = time();
        $_SESSION['success_login'] = 'Selamat datang, ' . $user['nama_lengkap'] . '!';

        header('Location: ../dashboard.php');
        exit();
    } else {
        $error = 'Nama pengguna atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GlowStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center;
        }
        .login-card {
            width: 100%; 
            max-width: 400px; 
            background: white;
            border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); 
            padding: 40px;
        }
        .form-control {
        border-top-left-radius: 12px;
        border-bottom-left-radius: 12px;
        }
        .input-group .btn {
            border-color: #dee2e6;
        }
        .btn-gradient {
            background: linear-gradient(135deg, #6fcfc3, #f2a7b8);
            border: none; 
            color: #fff; 
            font-weight: 600; 
            padding: 12px;
            border-radius: 12px; 
            transition: all 0.3s ease;
        }
        .btn-gradient:hover {
            transform: translateY(-2px); 
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            color: white;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <i class="bi bi-box-seam" style="font-size: 3rem; color: #5bbfc4;"></i>
            <h1 class="h3 mt-2 fw-bold">GlowStock</h1>
            <p class="text-muted">Silakan login untuk melanjutkan</p>
        </div>
        
        <form method="POST" id="formLogin">
            <div class="mb-3">
                <label class="form-label small fw-bold">Username</label>
                <input type="text" class="form-control" name="nama_user" value="admin" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold">Password</label>
                <div class="input-group">
                    <input type="password" class="form-control" name="password" id="password" value="admin123" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword" style="border-top-right-radius: 12px; border-bottom-right-radius: 12px;">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-gradient w-100" id="btnLogin">
                <span class="spinner-border spinner-border-sm d-none" id="loader"></span>
                <span id="textLogin"><i class="bi bi-box-arrow-in-right"></i> Masuk</span>
            </button>
        </form>
    </div>

    <script>
        const form = document.getElementById('formLogin');
        form.addEventListener('submit', function() {
            document.getElementById('btnLogin').disabled = true;
            document.getElementById('loader').classList.remove('d-none');
            document.getElementById('textLogin').classList.add('d-none');
        });

        <?php if ($error): ?>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '<?= $error ?>',
            confirmButtonColor: '#3b6f73',
            customClass: { popup: 'rounded-4' }
        });
        <?php endif; ?>
    </script>
</body>
</html>