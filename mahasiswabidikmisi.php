<?php
// mahasiswabidikmisi.php

require_once 'abstrak.php';

class MahasiswaBidikmisi extends Mahasiswa {
    private $nomorKIPkuliah;
    private $danaSakuSubsidi;

    public function __construct($id_mahasiswa, $nama_mahasiswa, $nim, $semester, $tarifUKTNominal, $nomorKIPkuliah, $danaSakuSubsidi) {
        parent::__construct($id_mahasiswa, $nama_mahasiswa, $nim, $semester, $tarifUKTNominal);
        $this->nomorKIPkuliah = $nomorKIPkuliah;
        $this->danaSakuSubsidi = $danaSakuSubsidi;
    }

    public function hitungTagihanSemester() {
        return 0;
    }

    public function tampilkanSpesifikasiAkademik() {
        return [
            'Nomor KIP Kuliah' => $this->nomorKIPkuliah,
            'Dana Saku Subsidi' => $this->danaSakuSubsidi
        ];
    }

    // Sinkronisasi Query dengan parameter objek koneksi $db
    public static function ambilDataBidikmisi($db) {
        $query = "SELECT * FROM tabel_mahasiswa WHERE jenis_pembayaran = 'Bidikmisi'";
        return $db->query($query);
    }

    public function getNomorKIPkuliah() {
        return $this->nomorKIPkuliah;
    }

    public function setNomorKIPkuliah($nomorKIPkuliah) {
        $this->nomorKIPkuliah = $nomorKIPkuliah;
    }

    public function getDanaSakuSubsidi() {
        return $this->danaSakuSubsidi;
    }

    public function setDanaSakuSubsidi($danaSakuSubsidi) {
        $this->danaSakuSubsidi = $danaSakuSubsidi;
    }
}