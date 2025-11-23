<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $photo->title }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Nunito', sans-serif;
            background: #f4f6f9;
        }

        .detail-wrapper {
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.18);
        }

        .detail-img {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: 8px;
        }

        .detail-title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .detail-caption {
            font-size: 18px;
            line-height: 28px;
            color: #555;
        }

        .detail-date {
            font-size: 14px;
            color: #777;
            margin-top: 18px;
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

    <div class="container py-4">

        <a href="/galeri"  style="margin-top: 36px;" class="back-btn">
            <ion-icon name="chevron-back-outline" style="font-size: 24px;" ></ion-icon>
            Kembali ke Galeri
        </a>

        <div class="detail-wrapper mt-4">

            <div class="row g-4 align-items-start">

                <!-- Gambar Kiri -->
                <div class="col-md-6">
                    <img src="{{ asset('storage/' . $photo->filename) }}" class="detail-img">
                </div>

                <!-- Info Kanan -->
                <div class="col-md-6">

                    <!-- TITLE -->
                    <h2 style="font-weight: bold;" class="detail-title">
                        {{ $photo->title }}
                    </h2>

                    <!-- CAPTION -->
                    <p class="detail-caption">
                        {{ $photo->caption }}
                    </p>

                    <!-- TANGGAL UPLOAD -->
                    <p class="detail-date">
                        Diunggah pada {{ $photo->created_at->format('d M Y, H:i') }}
                        @if ($photo->updated_at != $photo->created_at)
                            <span style="color:#0d6efd; font-weight:600;">(Diedit)</span>
                        @endif
                    </p>

                </div>

            </div>

        </div>

    </div>

</body>

</html>
