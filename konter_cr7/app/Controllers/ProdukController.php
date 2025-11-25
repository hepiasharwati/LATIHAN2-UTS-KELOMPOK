<?php
require_once "../app/Models/Produk.php";

class ProdukController {

    public function index() {
        $model = new Produk();
        $data = $model->getAll();

        require_once "../app/Views/produk/index.php";
    }

    public function create() {
        require_once "../app/Views/produk/create.php";
    }

    public function store() {
        $nama = $_POST['nama'];
        $harga = $_POST['harga'];

        $model = new Produk();
        $model->insert($nama, $harga);

        header("Location: index.php?c=produk");
    }

    public function edit() {
        $id = $_GET['id'];

        $model = new Produk();
        $produk = $model->getById($id);

        require_once "../app/Views/produk/edit.php";
    }

    public function update() {
        $id = $_POST['id'];
        $nama = $_POST['nama'];
        $harga = $_POST['harga'];

        $model = new Produk();
        $model->update($id, $nama, $harga);

        header("Location: index.php?c=produk");
    }

    public function delete() {
        $id = $_GET['id'];

        $model = new Produk();
        $model->delete($id);

        header("Location: index.php?c=produk");
    }
}
