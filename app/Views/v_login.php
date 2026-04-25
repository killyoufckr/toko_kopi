<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Kedai Kopi Senja</title>
    <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">
    <style>
        body {
            
            background-color: #3e2723; 
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0px 10px 25px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 400px;
        }
        .btn-kopi {
            background-color: #6d4c41; 
            color: white;
            border: none;
        }
        .btn-kopi:hover {
            background-color: #4e342e;
            color: #d7ccc8;
        }
        h3 { color: #3e2723; font-weight: bold; }
    </style>
</head>
<body>

<div class="login-card">
    <h3 class="text-center mb-4">☕ Login Kopi Senja</h3>
    
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('/loginAction') ?>" method="post">
        <?= csrf_field() ?> <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        
        <button type="submit" class="btn btn-kopi w-100 mt-2">Masuk ke Kedai</button>
    </form>
    
    <hr>
    <p class="text-center">Belum punya akun? <a href="<?= base_url('/register') ?>">Daftar sekarang</a></p>
</div>

</body>
</html>