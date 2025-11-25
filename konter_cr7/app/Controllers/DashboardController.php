<?php
require_once "../app/Models/Laporan.php";

class DashboardController {
    private $model;

    public function __construct($db) {
        $this->model = new Laporan($db);
    }

    public function index() {
        $totalTransaksi = $this->model->totalTransaksi();
        $totalPenjualan = $this->model->totalPenjualan();
        $perProduk      = $this->model->transaksiPerProduk();
        $terbaru        = $this->model->transaksiTerbaru();

        // Jumlah produk terjual (jumlah jenis produk)
        $totalProduk = $perProduk->num_rows;

        // Jika ingin total unit produk terjual, bisa pakai:
        // $totalProduk = $this->model->totalUnitProdukTerjual();

        require_once "../app/Views/dashboard/index.php";
    }
}
