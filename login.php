<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - E-Laundry</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* CSS KHUSUS HALAMAN LOGIN (OVERRIDE) */
        body {
            background-color: #d41b1b;
            /* Opsional: Background Gradient halus agar tidak sepi */
            background: linear-gradient(135deg, #4d48e3 0%, #e0e7ff 100%);
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            background: white;
            padding:  40px;
            border-radius: 20px;
            /* Shadow lebih tebal agar terlihat melayang */
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.15); 
            width: 100%;
            max-width: 390px; /* Lebar form */
            text-align: center;
            position: relative;
            overflow: hidden;
            animation: slideUp 0.6s ease-out;
        }

        /* Hiasan garis warna di atas kartu */
        .login-card::before {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 6px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }

        /* Logo di dalam Form */
        .login-logo {
            width: 250px;
            height: auto;
            margin-bottom: -50px;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
        }

        /* Input Group untuk Password & Mata */
        .password-group {
            position: relative;
            width: 100%;
        }
        
        /* Ikon Mata (Toggle) */
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #94a3b8;
            font-size: 0.9rem;
            z-index: 10;
        }
        .toggle-password:hover { color: var(--primary); }

        /* Style Input Form */
        .form-group { margin-bottom: 20px; text-align: left; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #475569; font-size: 0.9rem; }
        .form-control {
            width: 100%;
            padding: 12px 15px; /* Padding kanan disiapkan utk ikon mata */
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            transition: 0.3s;
            box-sizing: border-box; 
            font-family: inherit;
        }
        .form-control:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .btn-login-full {
            width: 100%; 
            margin-top: 15px; 
            height: 48px; 
            font-size: 1rem; 
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            background: var(--primary);
            color: white;
            border: none;
            transition: 0.3s;
        }
        .btn-login-full:hover {
            background: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(99, 102, 241, 0.3);
        }

        /* Tombol Kembali kecil di bawah */
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .back-link:hover { color: var(--primary); }

        /* Animasi Masuk */
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="login-card">
        
        <img src="logo.png" alt="Logo" class="login-logo">

        <h2 style="margin-top: 0; color: #1e293b; margin-bottom: 5px;">Selamat Datang</h2>
        <p style="color: #64748b; margin-bottom: 25px; font-size: 0.9rem;">Silakan login untuk mengelola sistem.</p>

        <?php 
        if(isset($_GET['pesan'])){
            if($_GET['pesan'] == "gagal"){
                echo "<div style='background:#fee2e2; color:#ef4444; padding:10px; border-radius:8px; margin-bottom:20px; font-size:0.85rem; border:1px solid #fecaca;'>Username atau Password Salah!</div>";
            } else if($_GET['pesan'] == "logout"){
                echo "<div style='background:#dcfce7; color:#16a34a; padding:10px; border-radius:8px; margin-bottom:20px; font-size:0.85rem; border:1px solid #bbf7d0;'>Logout Berhasil.</div>";
            }
        }
        ?>

        <form action="cek_login.php" method="post">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan Username" required autocomplete="off">
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="password-group">
                    <input type="password" name="password" id="passInput" class="form-control" placeholder="Masukkan Password" required>
                    <i class="fa-solid fa-eye toggle-password" onclick="togglePassword()"></i>
                </div>
            </div>

            <button type="submit" class="btn-login-full">MASUK</button>
        </form>

        <a href="index.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Kembali ke Website</a>
    </div>

    <script>
        function togglePassword() {
            var input = document.getElementById("passInput");
            var icon = document.querySelector(".toggle-password");
            
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
    </script>

</body>
</html>