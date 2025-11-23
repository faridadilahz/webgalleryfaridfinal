<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Sekolah</title>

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

        h1 {
            font-weight: bold;
        }

        .gallery-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 16px;
            overflow: hidden;
            transition: .25s ease;
            height: 480px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.15);
        }

        .gallery-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.24);
        }

        .gallery-img {
            border-radius: 4px;
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .caption-box {
            padding: 16px 0;
        }

        .title {
            font-size: 15px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 6px;
            color: #222;
        }

        .caption {
            font-size: 14px;
            text-align: center;
            color: #444;
            margin: 0;
        }

        .limit {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            /* batas 3 baris */
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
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

    <div class="container py-5">
        <!-- Tombol Kembali -->
        <a href="/beranda" class="back-btn">
            <ion-icon name="chevron-back-outline" style="font-size: 21px;"></ion-icon>
            Kembali ke Beranda
        </a>
        <h1 style="font-weight: bold;" class="text-center mb-4">Galeri SMK Negeri 4 Bogor</h1>



        <div style="margin-top: 16px;" class="row g-4">

            @forelse($photos as $photo)
                <div class="col-md-3 col-sm-6 col-6">
                    <a href="/galeri/{{ $photo->id }}" style="text-decoration:none; color:inherit;">
                    <div class="gallery-card">

                        <!-- Foto -->
                        <img src="{{ asset('storage/' . $photo->filename) }}" class="gallery-img">

                        <div class="caption-box">

                            <!-- Judul Foto -->
                            @if (!empty($photo->title))
                                <div class="limit"
                                    style="font-size: 21px; font-weight: bold; line-height: 32px; text-align: left;"
                                    class="title">
                                    {{ $photo->title }}
                                </div>
                            @endif

                            <!-- Caption -->
                            @if (!empty($photo->caption))
                                <p class="caption limit"
                                    style="font-size: 16px; color: #555; text-align: left; margin-top: 8px;"
                                    class="caption">
                                    {{ $photo->caption }}</p>
                            @endif

                            <p class="text-muted" style="font-size: 13px; margin-top: 12px;">
                                Diunggah pada {{ $photo->created_at->format('d M Y') }}
                                @if ($photo->updated_at != $photo->created_at)
                                    <span style="color: #0d6efd; font-weight: 600;">(Diedit)</span>
                                @endif
                            </p>




                        </div>
                    </div>
                    </a>
                </div>
            @empty
                <p class="text-center text-muted">Belum ada foto di galeri.</p>
            @endforelse

        </div>

    </div>

</body>

</html>
