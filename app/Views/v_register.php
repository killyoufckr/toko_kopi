<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun | Kopi Senja</title>
    <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">
    <style>
        body {
            background-color: #3e2723; 
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .reg-card {
            background: #fdfaf6; 
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
        .btn-register {
            background-color: #6d4c41; 
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
        }
        .btn-register:hover {
            background-color: #4e342e;
            color: #fff;
        }
        h3 { color: #3e2723; font-weight: bold; }
    </style>
</head>
<body>

<div class="reg-card">
    <h3 class="text-center mb-4">Daftar Akun</h3>
    
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('/registerAction') ?>" method="post">
        <?= csrf_field() ?> <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Pilih username" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Buat password" required>
        </div>
        
        <button type="submit" class="btn btn-register">Daftar Sekarang</button>
    </form>
    
    <p class="text-center mt-3">Sudah punya akun? <a href="<?= base_url('/login') ?>" style="color:#6d4c41;">Login di sini</a></p>
</div>

</body>
</html>