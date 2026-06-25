<?php
// view.php

require_once 'koneksi.php';
require_once 'abstrak.php';
require_once 'mahasiswamandiri.php';
require_once 'mahasiswabidikmisi.php';
require_once 'mahasiswaprestasi.php';

// 1. Instansiasi Koneksi
$koneksiObj = new Database();
$db = $koneksiObj->getConnection();

// 2. Fetch Data Kategori: Mandiri
$listMandiri = [];
$resultMandiri = MahasiswaMandiri::ambilDataMandiri($db);
if ($resultMandiri && $resultMandiri->num_rows > 0) {
    while ($row = $resultMandiri->fetch_assoc()) {
        $listMandiri[] = new MahasiswaMandiri(
            $row['id_mahasiswa'], $row['nama_mahasiswa'], $row['nim'], $row['semester'],
            $row['tarif_ukt_nominal'], $row['golongan_ukt'], $row['nama_wali']
        );
    }
}

// 3. Fetch Data Kategori: Bidikmisi
$listBidikmisi = [];
$resultBidikmisi = MahasiswaBidikmisi::ambilDataBidikmisi($db);
if ($resultBidikmisi && $resultBidikmisi->num_rows > 0) {
    while ($row = $resultBidikmisi->fetch_assoc()) {
        $listBidikmisi[] = new MahasiswaBidikmisi(
            $row['id_mahasiswa'], $row['nama_mahasiswa'], $row['nim'], $row['semester'],
            $row['tarif_ukt_nominal'], $row['nomor_kip_kuliah'], $row['dana_aku_subsidi']
        );
    }
}

// 4. Fetch Data Kategori: Prestasi
$listPrestasi = [];
$resultPrestasi = MahasiswaPrestasi::ambilDataPrestasi($db);
if ($resultPrestasi && $resultPrestasi->num_rows > 0) {
    while ($row = $resultPrestasi->fetch_assoc()) {
        $listPrestasi[] = new MahasiswaPrestasi(
            $row['id_mahasiswa'], $row['nama_mahasiswa'], $row['nim'], $row['semester'],
            $row['tarif_ukt_nominal'], $row['nama_instansi_beasiswa'], $row['minimal_ipk_syarat']
        );
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rincian Pembayaran UKT Per Kategori</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; }
        body { background-color: #f4f6f9; color: #333; padding: 30px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; }
        .btn-back { display: inline-block; padding: 10px 18px; background-color: #4a5568; color: white; text-decoration: none; border-radius: 6px; font-size: 13px; font-weight: 600; }
        .btn-back:hover { background-color: #2d3748; }
        
        .category-card { background: #fff; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); margin-bottom: 35px; overflow: hidden; border-left: 5px solid; }
        .category-card.mandiri { border-left-color: #2980b9; }
        .category-card.bidikmisi { border-left-color: #27ae60; }
        .category-card.prestasi { border-left-color: #f39c12; }

        .card-header { padding: 15px 20px; border-bottom: 1px solid #edf2f7; display: flex; justify-content: space-between; align-items: center; }
        .card-header h2 { font-size: 16px; }
        .mandiri h2 { color: #2980b9; } .bidikmisi h2 { color: #27ae60; } .prestasi h2 { color: #f39c12; }
        .badge { padding: 3px 10px; border-radius: 12px; font-size: 11px; color: #fff; font-weight: bold; }
        .mandiri .badge { background: #2980b9; } .bidikmisi .badge { background: #27ae60; } .prestasi .badge { background: #f39c12; }

        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { background-color: #f8fafc; color: #718096; font-weight: 600; padding: 12px 15px; text-transform: uppercase; font-size: 11px; border-bottom: 2px solid #edf2f7; }
        td { padding: 12px 15px; border-bottom: 1px solid #edf2f7; color: #4a5568; }
        .text-right { text-align: right; } .text-center { text-align: center; }
        .tagihan { font-weight: bold; }
        .mandiri .tagihan { color: #2980b9; } .bidikmisi .tagihan { color: #27ae60; } .prestasi .tagihan { color: #f39c12; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div>
            <h1 style="font-size: 24px; color: #1a202c;">Lembar Rincian Kategori Akademik</h1>
            <p style="font-size: 13px; color: #718096;">Data terklasifikasi berdasarkan instansiasi objek warisan (Inheritance)</p>
        </div>
        <a href="dashboard.php" class="btn-back">&larr; Kembali ke Dashboard</a>
    </div>

    <div class="category-card mandiri">
        <div class="card-header">
            <h2>Mahasiswa Jalur Mandiri</h2>
            <span class="badge"><?= count($listMandiri); ?> Record</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th class="text-center">ID</th><th>NIM</th><th>Nama</th><th class="text-center">Smt</th><th>Golongan</th><th>Wali</th><th class="text-right">Tagihan (+Ops)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listMandiri as $mhs): $spec = $mhs->tampilkanSpesifikasiAkademik(); ?>
                <tr>
                    <td class="text-center"><?= $mhs->getIdMahasiswa(); ?></td>
                    <td><strong><?= $mhs->getNim(); ?></strong></td>
                    <td><?= $mhs->getNamaMahasiswa(); ?></td>
                    <td class="text-center"><?= $mhs->getSemester(); ?></td>
                    <td><?= $spec['Golongan UKT']; ?></td>
                    <td><?= $spec['Nama Wali']; ?></td>
                    <td class="text-right tagihan">Rp <?= number_format($mhs->hitungTagihanSemester(), 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="category-card bidikmisi">
        <div class="card-header">
            <h2>Mahasiswa Jalur Bidikmisi / KIP-K</h2>
            <span class="badge"><?= count($listBidikmisi); ?> Record</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th class="text-center">ID</th><th>NIM</th><th>Nama</th><th class="text-center">Smt</th><th>No KIP-K</th><th class="text-right">Subsidi Saku</th><th class="text-right">Tagihan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listBidikmisi as $mhs): $spec = $mhs->tampilkanSpesifikasiAkademik(); ?>
                <tr>
                    <td class="text-center"><?= $mhs->getIdMahasiswa(); ?></td>
                    <td><strong><?= $mhs->getNim(); ?></strong></td>
                    <td><?= $mhs->getNamaMahasiswa(); ?></td>
                    <td class="text-center"><?= $mhs->getSemester(); ?></td>
                    <td><?= $spec['Nomor KIP Kuliah']; ?></td>
                    <td class="text-right">Rp <?= number_format($spec['Dana Saku Subsidi'], 0, ',', '.'); ?></td>
                    <td class="text-right tagihan" style="color: #27ae60;">Bebas Biaya (Rp 0)</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="category-card prestasi">
        <div class="card-header">
            <h2>Mahasiswa Jalur Prestasi</h2>
            <span class="badge"><?= count($listPrestasi); ?> Record</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th class="text-center">ID</th><th>NIM</th><th>Nama</th><th class="text-center">Smt</th><th>Instansi Beasiswa</th><th>Syarat IPK</th><th class="text-right">Tagihan (Sisa 25%)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listPrestasi as $mhs): $spec = $mhs->tampilkanSpesifikasiAkademik(); ?>
                <tr>
                    <td class="text-center"><?= $mhs->getIdMahasiswa(); ?></td>
                    <td><strong><?= $mhs->getNim(); ?></strong></td>
                    <td><?= $mhs->getNamaMahasiswa(); ?></td>
                    <td class="text-center"><?= $mhs->getSemester(); ?></td>
                    <td><?= $spec['Nama Instansi Beasiswa']; ?></td>
                    <td class="text-center">&ge; <?= $spec['Minimal IPK Syarat']; ?></td>
                    <td class="text-right tagihan">Rp <?= number_format($mhs->hitungTagihanSemester(), 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
<?php $db->close(); ?>