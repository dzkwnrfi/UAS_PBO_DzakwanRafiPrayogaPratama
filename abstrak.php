<?php
// abstrak.php

abstract class Mahasiswa {
    protected $id_mahasiswa;
    protected $nama_mahasiswa;
    protected $nim;
    protected $semester;
    protected $tarifUKTNominal;

    public function __construct($id_mahasiswa, $nama_mahasiswa, $nim, $semester, $tarifUKTNominal) {
        $this->id_mahasiswa = $id_mahasiswa;
        $this->nama_mahasiswa = $nama_mahasiswa;
        $this->nim = $nim;
        $this->semester = $semester;
        $this->tarifUKTNominal = $tarifUKTNominal;
    }

    abstract public function hitungTagihanSemester();
    abstract public function tampilkanSpesifikasiAkademik();

    public function getIdMahasiswa() {
        return $this->id_mahasiswa;
    }

    public function setIdMahasiswa($id_mahasiswa) {
        $this->id_mahasiswa = $id_mahasiswa;
    }

    public function getNamaMahasiswa() {
        return $this->nama_mahasiswa;
    }

    public function setNamaMahasiswa($nama_mahasiswa) {
        $this->nama_mahasiswa = $nama_mahasiswa;
    }

    public function getNim() {
        return $this->nim;
    }

    public function setNim($nim) {
        $this->nim = $nim;
    }

    public function getSemester() {
        return $this->semester;
    }

    public function setSemester($semester) {
        $this->semester = $semester;
    }

    public function getTarifUKTNominal() {
        return $this->tarifUKTNominal;
    }

    public function setTarifUKTNominal($tarifUKTNominal) {
        $this->tarifUKTNominal = $tarifUKTNominal;
    }
}