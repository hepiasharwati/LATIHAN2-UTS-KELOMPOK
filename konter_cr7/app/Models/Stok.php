<?php
class Stok {
    private $conn;
    private $table = "stok";

    public function __construct($db) {
         $this->conn = $db->conn; // ✅ BENAR
    }

    public function getAll() {
        $sql = "SELECT stok.*, produk.nama 
                FROM stok 
                JOIN produk ON produk.id = stok.id_produk";
        return $this->conn->query($sql);
    }

    public function getProduk() {
        $sql = "SELECT * FROM produk";
        return $this->conn->query($sql);
    }

    public function create($id_produk, $jumlah) {
        $sql = "INSERT INTO stok(id_produk, jumlah) VALUES('$id_produk', '$jumlah')";
        return $this->conn->query($sql);
    }

    public function getById($id) {
        $sql = "SELECT * FROM stok WHERE id=$id";
        return $this->conn->query($sql)->fetch_assoc();
    }

    public function update($id, $jumlah) {
        $sql = "UPDATE stok SET jumlah=$jumlah WHERE id=$id";
        return $this->conn->query($sql);
    }

    public function delete($id) {
        $sql = "DELETE FROM stok WHERE id=$id";
        return $this->conn->query($sql);
    }
}
