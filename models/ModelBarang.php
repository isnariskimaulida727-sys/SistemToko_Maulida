<?php
require_once 'config/koneksi.php';

class ModelBarang {
    // READ & JOIN TABLE (Tabel Barang dan Kategori)
    public function getBarangJoinKategori() {
        global $koneksi;
        $query = "SELECT barang.*, kategori.nama_kategori 
                  FROM barang 
                  JOIN kategori ON barang.id_kategori = kategori.id_kategori";
        $result = mysqli_query($koneksi, $query);
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }
}
?>