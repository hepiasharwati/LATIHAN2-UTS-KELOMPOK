<?php
if(session_status() == PHP_SESSION_NONE) session_start();

require_once "../app/Models/Laporan.php";

class LaporanController {
    private $model;

    public function __construct($db) {
        $this->model = new Laporan($db);
    }

    public function index() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?c=auth&m=index");
            exit;
        }

        $totalTransaksi = $this->model->totalTransaksi();
        $totalPenjualan = $this->model->totalPenjualan();
        $perProduk = $this->model->transaksiPerProduk();
        $terbaru = $this->model->transaksiTerbaru();

        require_once "../app/Views/laporan/index.php";
    }
}
