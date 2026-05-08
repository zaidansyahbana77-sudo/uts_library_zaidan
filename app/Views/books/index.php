<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS Library - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f0f2f5; }
        .navbar { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); }
        .card { border: none; border-radius: 12px; }
        .btn-add { background-color: #198754; color: white; border-radius: 8px; transition: 0.3s; }
        .btn-add:hover { background-color: #157347; color: white; transform: translateY(-2px); }
        .table-container { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .badge-id { background-color: #e9ecef; color: #495057; font-weight: 600; padding: 5px 10px; border-radius: 6px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#"><i class="bi bi-book-half me-2"></i>UTMJ Library</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="/books">Dashboard</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h3 class="fw-bold mb-0">Manajemen Buku</h3>
            <p class="text-muted">Kelola data koleksi perpustakaan kamu di sini.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="/books/create" class="btn btn-add shadow-sm px-4">
                <i class="bi bi-plus-lg me-2"></i>Tambah Koleksi Baru
            </a>
        </div>
    </div>

    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-hover align-middle border-0">
                <thead class="table-light">
                    <tr>
                        <th class="border-0">No</th>
                        <th class="border-0">Judul Buku</th>
                        <th class="border-0">Penulis</th>
                        <th class="border-0">Penerbit</th>
                        <th class="border-0">Tahun</th>
                        <th class="border-0 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($books)) : ?>
                        <?php $no = 1; ?>
                        <?php foreach ($books as $b) : ?>
                        <tr>
                            <td><span class="badge-id"><?= $no++; ?></span></td>
                            <td class="fw-semibold text-dark"><?= $b['title']; ?></td>
                            <td><i class="bi bi-person me-1"></i><?= $b['author']; ?></td>
                            <td><i class="bi bi-building me-1"></i><?= $b['publisher']; ?></td>
                            <td><span class="text-muted"><?= $b['year']; ?></span></td>
                            <td class="text-center">
                                <a href="/books/edit/<?= $b['id']; ?>" class="btn btn-outline-warning btn-sm border-0 me-1" title="Edit Data">
                                    <i class="bi bi-pencil-square fs-5"></i>
                                </a>
                                <a href="/books/delete/<?= $b['id']; ?>" class="btn btn-outline-danger btn-sm border-0" onclick="return confirm('Hapus buku ini?')" title="Hapus Data">
                                    <i class="bi bi-trash3 fs-5"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-archive text-muted fs-1 d-block mb-3"></i>
                                <span class="text-muted">Belum ada data buku yang tersimpan.</span>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="text-center mt-5 mb-4 text-muted small">
        <hr>
        <p>UTS Pemrograman Web &bull; <strong>Zaidan Syahbana</strong> &bull; Universitas Teknologi Muhammadiyah Jakarta</p>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>