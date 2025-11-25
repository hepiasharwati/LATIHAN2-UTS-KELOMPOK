<?php
class Laporan {
    private $db;

    public function __construct($koneksi) {
        $this->db = $koneksi;
    }

    // total transaksi
    public function totalTransaksi() {
        $sql = "SELECT COUNT(*) AS total FROM transaksi";
        return $this->db->query($sql)->fetch_assoc()['total'];
    }

    // total penjualan (Rp)
    public function totalPenjualan() {
        $sql = "SELECT SUM(total) AS total FROM transaksi";
        return $this->db->query($sql)->fetch_assoc()['total'] ?? 0;
    }

    // jumlah transaksi per produk
    public function transaksiPerProduk() {
        $sql = "SELECT p.nama, COUNT(t.id) AS jumlah, SUM(t.total) AS total
                FROM transaksi t
                JOIN produk p ON t.id_produk = p.id
                GROUP BY t.id_produk
                ORDER BY total DESC";
        return $this->db->query($sql);
    }

    // transaksi terbaru
    public function transaksiTerbaru($limit = 5) {
        $sql = "SELECT t.*, p.nama, s.jumlah AS jumlah_stok
                FROM transaksi t
                JOIN produk p ON t.id_produk = p.id
                LEFT JOIN stok s ON t.id_produk = s.id_produk
                ORDER BY t.id DESC
                LIMIT $limit";
        return $this->db->query($sql);
    }

    // total unit produk terjual (opsional lebih akurat)
    public function totalUnitProdukTerjual() {
        $sql = "SELECT SUM(qty) AS total_unit FROM transaksi";
        return $this->db->query($sql)->fetch_assoc()['total_unit'] ?? 0;
    }
}
