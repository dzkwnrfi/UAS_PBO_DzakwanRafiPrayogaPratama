<?php
// mahasiswaprestasi.php

require_once 'abstrak.php';

class MahasiswaPrestasi extends Mahasiswa {
    private $namaInstansiBeasiswa;
    private $nominalIpkSyarat;

    public function __construct($id_mahasiswa, $nama_mahasiswa, $nim, $semester, $tarifUKTNominal, $namaInstansiBeasiswa, $nominalIpkSyarat) {
        parent::__construct($id_mahasiswa, $nama_mahasiswa, $nim, $semester, $tarifUKTNominal);
        $this->namaInstansiBeasiswa = $namaInstansiBeasiswa;
        $this->nominalIpkSyarat = $nominalIpkSyarat;
    }

    public function hitungTagihanSemester() {
        return $this->tarifUKTNominal * 0.25;
    }

    public function tampilkanSpesifikasiAkademik() {
        return [
            'Nama Instansi Beasiswa' => $this->namaInstansiBeasiswa,
            'Minimal IPK Syarat' => $this->nominalIpkSyarat
        ];
    }

    // Sinkronisasi Query dengan parameter objek koneksi $db
    public static function ambilDataPrestasi($db) {
        $query = "SELECT * FROM tabel_mahasiswa WHERE jenis_pembayaran = 'prestasi'";
        return $db->query($query);
    }

    public function getNamaInstansiBeasiswa() {
        return $this->namaInstansiBeasiswa;
    }

    public function setNamaInstansiBeasiswa($namaInstansiBeasiswa) {
        $this->namaInstansiBeasiswa = $namaInstansiBeasiswa;
    }

    public function getNominalIpkSyarat() {
        return $this->nominalIpkSyarat;
    }

    public function setNominalIpkSyarat($nominalIpkSyarat) {
        $this->nominalIpkSyarat = $nominalIpkSyarat;
    }
}