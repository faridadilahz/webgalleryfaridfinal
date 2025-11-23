<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: #f4f6f9;
            box-sizing: border-box;
            margin-bottom: 48px;
        }

        .navbar-custom {
            background-color: #093FB4 !important;
        }

        .navbar-custom .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 21px;
        }

        .logout-btn {
            background: #ef4444;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            color: white !important;
        }

        .card-upload,
        .card-photo {
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            background: white;
            margin-bottom: 20px;
        }

        .img-photo {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
        }

        .card-photo {
            border-radius: 12px !important;
            padding: 16px;
            height: 496px;
        }

        .limit {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            /* batas 3 baris */
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-custom py-3 sticky-top">

        <div class="container">
            <a style="font-size: 21px;" class="navbar-brand" href="#">Dashboard Admin SMK Negeri 4 Bogor</a>
            <a href="/logout" class="logout-btn" onclick="return confirm('Yakin ingin logout dari dashboard?');">
                Logout
            </a>

        </div>
    </nav>

    <div class="container">
        <h1 style="font-weight: bold;  margin-top: 48px;" class="mb-4">Kelola Galeri Sekolah</h1>

        <!-- Notifikasi -->
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Form Upload -->
        <div class="card-upload">
            <form action="/dashboard/upload" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label style="font-size: 21px;" for="photo" class="form-label">Pilih Foto</label>
                    <input style="font-size: 19px;" type="file" name="photo" id="photo" class="form-control"
                        accept="image/*" required>
                </div>
                <div class="mb-3">
                    <label for="title" style="font-size: 21px;" class="form-label">Judul Foto</label>
                    <input type="text" style="font-size: 19px;" name="title" id="title" class="form-control"
                        placeholder="Masukkan judul foto">
                </div>

                <div class="mb-3">
                    <label for="caption" style="font-size: 21px;" class="form-label">Caption Foto</label>
                    <input type="text" style="font-size: 19px;" name="caption" id="caption" class="form-control"
                        placeholder="Masukkan caption" required>
                </div>
                <button type="submit" style="font-size: 19px; margin-top: 8px; margin-bottom: 8px;"
                    class="btn btn-primary">Upload Foto</button>
            </form>
        </div>

        <h2 style="font-weight: bold;" class="mt-5 mb-3">Galeri Sekolah</h2>
        <div class="row">
            @foreach ($photos as $photo)
                <div class="col-md-3">
                    <div class="card-photo">
                        <img src="{{ asset('storage/' . $photo->filename) }}" alt="Foto Galeri" class="img-photo mb-2">

                        @if ($photo->title)
                            <h5 class="limit" style="font-size: 21px; margin-top: 8px; font-weight: bold;" class="fw-bold">
                                {{ $photo->title }}</h5>
                        @endif

                        <p class="limit" style="font-size: 16px; color: #555;">{{ $photo->caption }}</p>
                        <a href="/dashboard/edit/{{ $photo->id }}" style="font-size: 16px;"
                            class="btn btn-primary btn-sm w-100 mb-1">Edit</a>
                        <form action="/dashboard/delete/{{ $photo->id }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="font-size: 16px; margin-top: 4px;"
                                class="btn btn-danger btn-sm w-100">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
