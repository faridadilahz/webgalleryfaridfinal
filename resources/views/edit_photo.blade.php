<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Foto & Caption</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: #f4f6f9;
        }

        .container {
            margin-top: 48px;
            margin-bottom: 48px;
        }

        .img-preview {
            max-height: 300px;
            object-fit: cover;
            border-radius: 8px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 20px;
            text-decoration: none;
            margin-bottom: 15px;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="container">

        <!-- Tombol Kembali -->
        <a href="/dashboard" class="back-btn">
            <ion-icon name="chevron-back-outline" style="font-size: 24px;"></ion-icon>
            Kembali ke Dashboard
        </a>

        <h1 style="font-weight: bold;" class="mb-4">Edit Foto, Judul & Caption</h1>

        <div class="card p-4">
            <img src="{{ asset('storage/' . $photo['filename']) }}" class="img-fluid img-preview mb-3">

            <form action="/dashboard/edit/{{ $photo['id'] }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label style="font-size: 21px;">Foto (Diamkan jika tak ingin diubah)</label>
                    <input style="font-size: 19px;" type="file" name="photo" class="form-control">
                </div>
                <div class="mb-3">
                    <label style="font-size: 21px;">Judul Foto</label>
                    <input style="font-size: 19px;" type="text" name="title" class="form-control"
                        value="{{ $photo['title'] ?? '' }}">
                </div>
                <div class="mb-3">
                    <label style="font-size: 21px;">Caption</label>
                    <input style="font-size: 19px;" type="text" name="caption" class="form-control"
                        value="{{ $photo['caption'] ?? '' }}">
                </div>

                <button type="submit" style="font-size: 19px; margin-top: 8px;" class="btn btn-primary">Update</button>
            </form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
