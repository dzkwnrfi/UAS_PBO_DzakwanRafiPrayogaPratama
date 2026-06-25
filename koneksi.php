<?php
// koneksi.php

class Database {
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "DB_UAS_PBO_TI1D_DakwanRafiPrayogaPrataama";
    public $db;

    // Constructor otomatis berjalan saat objek 'new Database()' dibuat
    public function __construct() {
        $this->db = new mysqli($this->host, $this->username, $this->password, $this->database);

        // Validasi koneksi
        if ($this->db->connect_error) {
            die("Koneksi ke database gagal: " . $this->db->connect_error);
        } else {
            // Pesan sukses berupa alert kecil di pojok layar atau teks tersembunyi
            echo "<script>console.log('Koneksi Database Berhasil Terhubung!');</script>";
        }
    }

    public function getConnection() {
        return $this->db;
    }
}
?>