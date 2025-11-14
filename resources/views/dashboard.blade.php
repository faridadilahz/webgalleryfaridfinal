<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; background: #f4f6f9; }
        .navbar { background: #1f2937; }
        .navbar .navbar-brand, .logout-btn { color: white; font-weight: 600; }
        .logout-btn { background: #ef4444; padding: 6px 12px; border-radius: 6px; text-decoration: none; }
        .container { margin-top: 40px; }
        .card-upload, .card-photo { padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); background: white; margin-bottom: 20px; }
        .img-photo { width: 100%; height: 200px; object-fit: cover; border-radius: 8px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg p-3">
    <div class="container">
        <a class="navbar-brand" href="#">Dashboard Admin</a>
        <a href="/logout" class="logout-btn">Logout</a>
    </div>
</nav>

<div class="container">
    <h1 class="mb-4">Kelola Galeri Sekolah</h1>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Form Upload -->
    <div class="card-upload">
        <form action="/dashboard/upload" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="caption" class="form-label">Caption Foto</label>
                <input type="text" name="caption" id="caption" class="form-control" placeholder="Masukkan caption" required>
            </div>
            <div class="mb-3">
                <label for="photo" class="form-label">Pilih Foto</label>
                <input type="file" name="photo" id="photo" class="form-control" accept="image/*" required>
            </div>
            <button type="submit" class="btn btn-primary">Upload Foto</button>
        </form>
    </div>

    <!-- List Galeri -->
    <h2 class="mt-5 mb-3">Galeri Sekolah</h2>
    <div class="row">
        @foreach($photos as $photo)
        <div class="col-md-3">
            <div class="card-photo">
                <img src="{{ asset('storage/' . $photo->filename) }}" alt="Foto Galeri" class="img-photo mb-2">
                <p>{{ $photo->caption }}</p>
                <a href="/dashboard/edit/{{ $photo->id }}" class="btn btn-warning btn-sm w-100 mb-1">Edit</a>
                <form action="/dashboard/delete/{{ $photo->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm w-100">Hapus</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
