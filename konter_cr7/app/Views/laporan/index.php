<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #eef1ff; /* Biru pastel lembut */
        }

        h3 {
            color: #3f3d56;  /* Ungu gelap elegan */
            font-weight: 600;
        }

        /* CARD WARNA GRADIENT BIRU UNGU */
        .card-gradient {
            background: linear-gradient(135deg, #6a5acd, #7f7fee);
            color: white;
            border: none;
        }

        .card-gradient-green {
            background: linear-gradient(135deg, #4caf50, #6bcf72);
            color: white;
            border: none;
        }

        /* Card header biru ungu */
        .header-purple {
            background-color: #6a5acd; 
            color: white;
            font-weight: bold;
        }

        .header-purple-light {
            background-color: #8b86ff;
            color: white;
            font-weight: bold;
        }

        /* Hover tabel */
        .table-hover tbody tr:hover {
            background-color: #f0f2ff;
        }

        /* Border tabel */
        table {
            border: 1px solid #d7d9ff;
        }

        thead {
            background-color: #6a5acd;
            color: white;
        }

        /* Tombol */
        .btn-secondary {
            background-color: #7e77d7;
            border-color: #7e77d7;
        }
        .btn-secondary:hover {
            background-color: #6a63c7;
        }

        .btn-primary {
            background-color: #6a5acd;
            border-color: #6a5acd;
        }
        .btn-primary:hover {
            background-color: #5a4abc;
        }

    </style>
</head>
<body>

<div class="container mt-4">

    <!-- Header + Kembali -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Laporan Transaksi</h3>
        <a href="index.php?c=dashboard" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Statistik -->
    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card card-gradient mb-3 shadow">
                <div class="card-body">
                    <h5 class="card-title">Total Transaksi</h5>
                    <p class="card-text display-6"><?= $totalTransaksi ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-gradient-green mb-3 shadow">
                <div class="card-body">
                    <h5 class="card-title">Total Penjualan</h5>
                    <p class="card-text display-6">Rp <?= number_format($totalPenjualan) ?></p>
                </div>
            </div>
        </div>

    </div>

    <!-- Tabel Per Produk -->
    <div class="card shadow-sm mb-4">
        <div class="card-header header-purple">
            Transaksi per Produk
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Jumlah Transaksi</th>
                            <th>Total Penjualan (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $perProduk->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= $row['jumlah'] ?></td>
                            <td>Rp <?= number_format($row['total']) ?></td>
                        </tr>
                        <?php endwhile; ?>

                        <?php if($perProduk->num_rows == 0): ?>
                        <tr>
                            <td colspan="3" class="text-center">Belum ada transaksi per produk.</td>
                        </tr>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabel Transaksi Terbaru -->
    <div class="card shadow-sm mb-4">
        <div class="card-header header-purple-light">
            Transaksi Terbaru
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Total (Rp)</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while($row = $terbaru->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= $row['qty'] ?></td>
                            <td>Rp <?= number_format($row['total']) ?></td>
                            <td>
                                <a href="index.php?c=transaksi&m=edit&id=<?= $row['id'] ?>" 
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                <a onclick="return confirm('Hapus transaksi ini?')" 
                                   href="index.php?c=transaksi&m=delete&id=<?= $row['id'] ?>" 
                                   class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>

                        <?php if($terbaru->num_rows == 0): ?>
                        <tr>
                            <td colspan="5" class="text-center">Belum ada transaksi terbaru.</td>
                        </tr>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
