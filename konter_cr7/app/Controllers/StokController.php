<?php 
require_once "../config/database.php";
require_once "../app/Models/Stok.php";

class StokController {

    public function index() {
        $db = new Database();
        $model = new Stok($db);
        $data = $model->getAll();

        require_once "../app/Views/stok/index.php";
    }

    public function create() {
        $db = new Database();
        $model = new Stok($db);
        $produk = $model->getProduk();

        require_once "../app/Views/stok/create.php";
    }

    public function store() {
        $id_produk = $_POST['id_produk'];
        $jumlah = $_POST['jumlah'];

        $db = new Database();
        $model = new Stok($db);
        $model->create($id_produk, $jumlah);

        header("Location: index.php?c=stok");
    }

    public function edit() {
        $id = $_GET['id'];

        $db = new Database();
        $model = new Stok($db);
        $stok = $model->getById($id);

        require_once "../app/Views/stok/edit.php";
    }

    public function update() {
        $id = $_POST['id'];
        $jumlah = $_POST['jumlah'];

        $db = new Database();
        $model = new Stok($db);
        $model->update($id, $jumlah);

        header("Location: index.php?c=stok");
    }

    public function delete() {
        $id = $_GET['id'];

        $db = new Database();
        $model = new Stok($db);
        $model->delete($id);

        header("Location: index.php?c=stok");
    }
}


?>
