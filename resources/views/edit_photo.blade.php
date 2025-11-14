<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Foto & Caption</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
    body { font-family: 'Inter', sans-serif; background: #f4f6f9; }
    .container { margin-top: 50px; }
    .img-preview { max-height: 300px; object-fit: cover; border-radius: 8px; }
</style>
</head>
<body>
<div class="container">
    <h1 class="mb-4">Edit Foto & Caption</h1>

    <div class="card p-4">
        <img src="{{ asset('storage/' . $photo['filename']) }}" class="img-fluid img-preview mb-3">

<form action="/dashboard/edit/{{ $photo['id'] }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Caption</label>
        <input type="text" name="caption" class="form-control" value="{{ $photo['caption'] ?? '' }}">
    </div>

    <div class="mb-3">
        <label>Foto (Diamkan jika tak ingin diubah)</label>
        <input type="file" name="photo" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
</form>

    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
