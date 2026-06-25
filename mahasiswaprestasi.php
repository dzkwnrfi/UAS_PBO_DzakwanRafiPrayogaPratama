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
        return $this->tarifUKTNominal;
    }

    public function tampilkanSpesifikasiAkademik() {
        return [
            'Nama Instansi Beasiswa' => $this->namaInstansiBeasiswa,
            'Minimal IPK Syarat' => $this->nominalIpkSyarat
        ];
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