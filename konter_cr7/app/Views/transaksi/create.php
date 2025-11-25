<?php if(!isset($_SESSION)) session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="p-4">

<?php require_once "../app/Views/partials/navbar.php"; ?>

<div class="container">
    <h3 class="mb-3">Tambah Transaksi</h3>

    <form action="index.php?c=transaksi&m=store" method="POST">
        <div class="mb-3">
            <label>Produk</label>
            <select name="id_produk" class="form-select" required>
                <option value="">-- Pilih Produk --</option>
                <?php while($p = $produk->fetch_assoc()): ?>
                    <option value="<?= $p['id'] ?>">
                        <?= htmlspecialchars($p['nama']) ?> (Rp <?= number_format($p['harga']) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Qty</label>
            <input type="number" name="qty" class="form-control" min="1" value="1" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="" readonly>
            <small class="text-muted">Harga akan otomatis berdasarkan produk yang dipilih</small>
        </div>

        <div class="mt-3 d-flex gap-2">
            <button type="submit" class="btn btn-success">
                <i class="bi bi-check-lg"></i> Simpan
            </button>
            <a href="index.php?c=transaksi&m=index" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>

<!-- SCRIPT PERBAIKAN HARGA (TIDAK MENGUBAH STRUKTUR FORM) -->
<script>
document.querySelector("select[name='id_produk']").addEventListener("change", function() {
    let opsi = this.options[this.selectedIndex];
    let teks = opsi.textContent;

    // Tangkap angka meskipun pakai titik ATAU koma
    let match = teks.match(/Rp\s*([\d\.,]+)/);

    if (match) {
        // Ubah 15,000 → 15000 (hilangkan koma & titik)
        let harga = match[1].replace(/[.,]/g, ""); 
        document.querySelector("input[name='harga']").value = harga;
    }
});
</script>


</body>
</html>
