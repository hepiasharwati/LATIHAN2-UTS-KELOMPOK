<?php
class Transaksi {
    private $db;

    public function __construct($koneksi) {
        $this->db = $koneksi;
    }

    // ambil semua transaksi, bisa filter produk
    public function getAll($produkFilter = '') {
        $sql = "SELECT t.*, p.nama, p.harga, s.jumlah as jumlah_stok
                FROM transaksi t
                JOIN produk p ON t.id_produk = p.id
                JOIN stok s ON s.id_produk = p.id";
        if ($produkFilter != '') {
            $sql .= " WHERE t.id_produk = $produkFilter";
        }
        $sql .= " ORDER BY t.id DESC";
        return $this->db->query($sql);
    }

    // ambil semua produk
    public function getProduk() {
        $sql = "SELECT * FROM produk ORDER BY nama ASC";
        return $this->db->query($sql);
    }

    // tambah transaksi
    public function insert($id_produk, $qty, $total) {
        $stok = $this->db->query("SELECT jumlah FROM stok WHERE id_produk=$id_produk")->fetch_assoc();
        if ($stok['jumlah'] < $qty) return false;

        $this->db->query("UPDATE stok SET jumlah = jumlah - $qty WHERE id_produk=$id_produk");
        $sql = "INSERT INTO transaksi (id_produk, qty, total) VALUES ($id_produk, $qty, $total)";
        return $this->db->query($sql);
    }

    // ambil transaksi berdasarkan ID
    public function getById($id) {
        $sql = "SELECT t.*, p.nama, p.harga 
                FROM transaksi t
                JOIN produk p ON t.id_produk = p.id
                WHERE t.id = $id";
        return $this->db->query($sql)->fetch_assoc();
    }

    // update transaksi
    public function update($id, $id_produk, $qty, $total) {
        $old = $this->getById($id);
        if (!$old) return false;

        // kembalikan stok lama
        $this->db->query("UPDATE stok SET jumlah = jumlah + {$old['qty']} WHERE id_produk={$old['id_produk']}");

        // cek stok baru
        $stok = $this->db->query("SELECT jumlah FROM stok WHERE id_produk=$id_produk")->fetch_assoc();
        if ($stok['jumlah'] < $qty) return false;

        // kurangi stok baru
        $this->db->query("UPDATE stok SET jumlah = jumlah - $qty WHERE id_produk=$id_produk");

        // update transaksi
        $sql = "UPDATE transaksi SET id_produk=$id_produk, qty=$qty, total=$total WHERE id=$id";
        return $this->db->query($sql);
    }

    // hapus transaksi
    public function delete($id) {
        $trans = $this->getById($id);
        if ($trans) {
            $this->db->query("UPDATE stok SET jumlah = jumlah + {$trans['qty']} WHERE id_produk={$trans['id_produk']}");
        }

        $sql = "DELETE FROM transaksi WHERE id=$id";
        return $this->db->query($sql);
    }
}