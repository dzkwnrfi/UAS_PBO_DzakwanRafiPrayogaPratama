<?php
// mahasiswamandiri.php

require_once 'abstrak.php';

class MahasiswaMandiri extends Mahasiswa {
    private $golonganUkt;
    private $namaWali;

    public function __construct($id_mahasiswa, $nama_mahasiswa, $nim, $semester, $tarifUKTNominal, $golonganUkt, $namaWali) {
        parent::__construct($id_mahasiswa, $nama_mahasiswa, $nim, $semester, $tarifUKTNominal);
        $this->golonganUkt = $golonganUkt;
        $this->namaWali = $namaWali;
    }

    public function hitungTagihanSemester() {
        return $this->tarifUKTNominal + 100000;
    }

    public function tampilkanSpesifikasiAkademik() {
        return [
            'Golongan UKT' => $this->golonganUkt,
            'Nama Wali' => $this->namaWali
        ];
    }

    // Sinkronisasi Query dengan parameter objek koneksi $db
    public static function ambilDataMandiri($db) {
        $query = "SELECT * FROM tabel_mahasiswa WHERE jenis_pembayaran = 'Mandiri'";
        return $db->query($query);
    }

    public function getGolonganUkt() {
        return $this->golonganUkt;
    }

    public function setGolonganUkt($golonganUkt) {
        $this->golonganUkt = $golonganUkt;
    }

    public function getNamaWali() {
        return $this->namaWali;
    }

    public function setNamaWali($namaWali) {
        $this->namaWali = $namaWali;
    }
}