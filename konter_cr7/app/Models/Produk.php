<?php
require_once "../config/database.php";

class Produk {
    private $conn;
    private $table = "produk";

    public function __construct() {
        $db = new Database();
        $this->conn = $db->conn; // ✅ BENAR
    }

    public function getAll() {
        return $this->conn->query("SELECT * FROM $this->table");
    }

    public function insert($nama, $harga) {
        return $this->conn->query("INSERT INTO $this->table(nama, harga) VALUES('$nama', '$harga')");
    }

    public function getById($id) {
        return $this->conn->query("SELECT * FROM $this->table WHERE id=$id")->fetch_assoc();
    }

    public function update($id, $nama, $harga) {
        return $this->conn->query("UPDATE $this->table SET nama='$nama', harga='$harga' WHERE id=$id");
    }

    public function delete($id) {
        return $this->conn->query("DELETE FROM $this->table WHERE id=$id");
    }
}
