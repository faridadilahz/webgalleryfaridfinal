<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: #f3f4f6;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-card {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 480px;
        }
        .login-card h2 {
            margin-bottom: 30px;
            font-weight: 600;
            text-align: center;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 18px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h2 style="font-size: 36px; font-weight:bold;">Login Admin SMK Negeri 4 Bogor</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="/login" method="POST">
        @csrf
        <div class="mb-3">
            <label for="email" style="font-size: 21px;" class="form-label">Email</label>
            <input type="email" name="email" style="font-size: 19px;" class="form-control" required placeholder="">
        </div>
        <div class="mb-4">
            <label for="password" style="font-size: 21px;" class="form-label">Password</label>
            <input type="password" name="password" style="font-size: 19px;" class="form-control" required placeholder="">
        </div>
        <button type="submit" style="font-size: 21px;" class="btn btn-primary w-100">Login</button>

        <!-- Tombol Kembali -->
        <a href="/beranda" class="back-btn">
            <ion-icon name="chevron-back-outline" style="font-size: 21px;"></ion-icon>
            Kembali ke Beranda
        </a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
