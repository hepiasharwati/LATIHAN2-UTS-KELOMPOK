<?php
require_once "../app/Models/Transaksi.php";

class TransaksiController {
    private $model;

    public function __construct($db) {
        $this->model = new Transaksi($db);
    }

    public function index() {
        $produkFilter = $_GET['produk'] ?? '';
        $data = $this->model->getAll($produkFilter);
        $produk = $this->model->getProduk();
        require_once "../app/Views/transaksi/index.php";
    }

    public function create() {
        $produk = $this->model->getProduk();
        require_once "../app/Views/transaksi/create.php";
    }

    public function store() {
        $id_produk = $_POST['id_produk'];
        $qty = (int) $_POST['qty'];
        $harga = (int) $_POST['harga'];
        $total = $qty * $harga;

        $proses = $this->model->insert($id_produk, $qty, $total);
        if (!$proses) {
            echo "<script>alert('Stok tidak cukup!');history.back();</script>";
            return;
        }
        header("Location: index.php?c=transaksi");
    }

    public function edit() {
        $id = $_GET['id'];
        $transaksi = $this->model->getById($id);
        $produk = $this->model->getProduk();
        require_once "../app/Views/transaksi/edit.php";
    }

    public function update() {
        $id = $_GET['id'];
        $id_produk = $_POST['id_produk'];
        $qty = (int) $_POST['qty'];
        $harga = (int) $_POST['harga'];
        $total = $qty * $harga;

        $proses = $this->model->update($id, $id_produk, $qty, $total);
        if (!$proses) {
            echo "<script>alert('Stok tidak cukup!');history.back();</script>";
            return;
        }
        header("Location: index.php?c=transaksi");
    }

    public function delete() {
        $id = $_GET['id'];
        $this->model->delete($id);
        header("Location: index.php?c=transaksi");
    }
}