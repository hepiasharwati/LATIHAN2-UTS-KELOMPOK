<?php if(!isset($_SESSION)) session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f3f4f7;
        }

        .header-elegant {
            background: linear-gradient(135deg, #4c6ef5, #b197fc);
            padding: 25px;
            border-radius: 18px;
            color: white;
            box-shadow: 0 6px 18px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-elegant img {
            width: 60px;
        }

        .stat-card {
            border-radius: 18px;
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.6);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
            transition: 0.25s;
            padding: 18px;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }

        .stat-icon {
            width: 85px;
            border-radius: 12px;
            object-fit: cover;
        }

        table {
            border-radius: 16px;
            overflow: hidden;
        }
    </style>
</head>

<body class="p-4">

<?php require_once "../app/Views/partials/navbar.php"; ?>

<div class="container">

    <!-- Elegant Header -->
    <div class="header-elegant mb-4">
        <img src="https://cdn-icons-png.flaticon.com/512/993/993681.png" alt="">
        <h3 class="fw-bold mb-0">Dashboard Penjualan</h3>
    </div>

    <!-- Statistik -->
    <div class="row mb-4 g-4">

        <div class="col-md-4">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary">Total Transaksi</small>
                    <h3 class="fw-bold"><?= $totalTransaksi ?></h3>
                </div>
                <img src="https://cdn-icons-png.flaticon.com/512/6470/6470993.png" class="stat-icon">
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary">Total Penjualan</small>
                    <h3 class="fw-bold">Rp <?= number_format($totalPenjualan) ?></h3>
                </div>
                <img src="https://cdn-icons-png.flaticon.com/512/891/891462.png" class="stat-icon">
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary">Produk Terjual</small>
                    <h3 class="fw-bold"><?= $totalProduk ?? 0 ?></h3>
                </div>
                <img src="https://cdn-icons-png.flaticon.com/512/1040/1040230.png" class="stat-icon">
            </div>
        </div>

    </div>

    <!-- Transaksi Produk -->
    <h5 class="fw-bold mb-2">📦 Transaksi per Produk</h5>
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</>
                        <th>Produk</th>
                        <th>Jumlah Transaksi</th>
                        <th>Total Penjualan (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while($row = $perProduk->fetch_assoc()): ?>
                    <tr>
                         <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= $row['jumlah'] ?></td>
                        <td>Rp <?= number_format($row['total']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <h5 class="fw-bold mb-2">🧾 Transaksi Terbaru</h5>
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Total (Rp)</th>
                        <th>Status Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $terbaru->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= $row['qty'] ?></td>
                        <td>Rp <?= number_format($row['total']) ?></td>
                        <td><span class="badge bg-success">Cukup</span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
