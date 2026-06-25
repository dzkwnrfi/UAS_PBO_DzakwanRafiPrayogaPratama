<?php
// view.php

// 1. Koneksi Database
$host     = "localhost";
$username = "root";
$password = "";
$database = "DB_UAS_PBO_TI1D_DakwanRafiPrayogaPrataama";

$db = new mysqli($host, $username, $password, $database);

if ($db->connect_error) {
    die("Koneksi ke database gagal: " . $db->connect_error);
}

// 2. Import Class OOP
require_once 'abstrak.php';
require_once 'mahasiswamandiri.php';
require_once 'mahasiswabidikmisi.php';
require_once 'mahasiswaprestasi.php';

// 3. Mengambil Data Mahasiswa Mandiri
$listMandiri = [];
$resultMandiri = MahasiswaMandiri::ambilDataMandiri($db);
if ($resultMandiri && $resultMandiri->num_rows > 0) {
    while ($row = $resultMandiri->fetch_assoc()) {
        $listMandiri[] = new MahasiswaMandiri(
            $row['id_mahasiswa'],
            $row['nama_mahasiswa'],
            $row['nim'],
            $row['semester'],
            $row['tarif_ukt_nominal'],
            $row['golongan_ukt'],
            $row['nama_wali']
        );
    }
}

// 4. Mengambil Data Mahasiswa Bidikmisi
$listBidikmisi = [];
$resultBidikmisi = MahasiswaBidikmisi::ambilDataBidikmisi($db);
if ($resultBidikmisi && $resultBidikmisi->num_rows > 0) {
    while ($row = $resultBidikmisi->fetch_assoc()) {
        $listBidikmisi[] = new MahasiswaBidikmisi(
            $row['id_mahasiswa'],
            $row['nama_mahasiswa'],
            $row['nim'],
            $row['semester'],
            $row['tarif_ukt_nominal'],
            $row['nomor_kip_kuliah'],
            $row['dana_aku_subsidi']
        );
    }
}

// 5. Mengambil Data Mahasiswa Prestasi
$listPrestasi = [];
$resultPrestasi = MahasiswaPrestasi::ambilDataPrestasi($db);
if ($resultPrestasi && $resultPrestasi->num_rows > 0) {
    while ($row = $resultPrestasi->fetch_assoc()) {
        $listPrestasi[] = new MahasiswaPrestasi(
            $row['id_mahasiswa'],
            $row['nama_mahasiswa'],
            $row['nim'],
            $row['semester'],
            $row['tarif_ukt_nominal'],
            $row['nama_instansi_beasiswa'],
            $row['minimal_ipk_syarat']
        );
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Registrasi Pembayaran Kuliah</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: #fff;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            letter-spacing: 1px;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .container {
            max-width: 1300px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            margin-bottom: 40px;
            overflow: hidden;
            border-top: 4px solid #1e3c72;
        }
        .card.bidikmisi { border-top-color: #2ecc71; }
        .card.prestasi { border-top-color: #f1c40f; }
        
        .card-header {
            padding: 15px 20px;
            background-color: #fafbfc;
            border-bottom: 1px solid #eef2f5;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-header h2 {
            margin: 0;
            font-size: 18px;
            color: #2c3e50;
        }
        .badge-count {
            background-color: #eef2f5;
            color: #555;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }
        th {
            background-color: #f8f9fa;
            color: #6c757d;
            font-weight: 600;
            padding: 15px 20px;
            border-bottom: 2px solid #eef2f5;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
        }
        td {
            padding: 15px 20px;
            border-bottom: 1px solid #eef2f5;
            color: #495057;
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr:hover {
            background-color: #fcfdfe;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        
        .tagihan-box {
            font-weight: bold;
            color: #2c3e50;
        }
        .status-free {
            color: #27ae60;
            background-color: #e8f8f0;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
        .status-pay {
            color: #2980b9;
            background-color: #e3f2fd;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Sistem Informasi Pembayaran UKT Mahasiswa</h1>
    <p>Database: DB_UAS_PBO_TI1D_DakwanRafiPrayogaPrataama</p>
</div>

<div class="container">

    <div class="card">
        <div class="card-header">
            <h2>Kategori: Mahasiswa Mandiri</h2>
            <span class="badge-count"><?= count($listMandiri); ?> Mahasiswa</span>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th class="text-center" width="60">ID</th>
                        <th>NIM</th>
                        <th>Nama Lengkap</th>
                        <th class="text-center">Semester</th>
                        <th>Golongan</th>
                        <th>Nama Wali</th>
                        <th class="text-right">Tarif Dasar</th>
                        <th class="text-right">Total Tagihan (+Ops)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($listMandiri)): ?>
                        <tr><td colspan="8" class="text-center">Tidak ada data mahasiswa mandiri.</td></tr>
                    <?php else: ?>
                        <?php foreach ($listMandiri as $mhs): ?>
                            <?php $spec = $mhs->tampilkanSpesifikasiAkademik(); ?>
                            <tr>
                                <td class="text-center"><?= $mhs->getIdMahasiswa(); ?></td>
                                <td><strong><?= $mhs->getNim(); ?></strong></td>
                                <td><?= $mhs->getNamaMahasiswa(); ?></td>
                                <td class="text-center"><?= $mhs->getSemester(); ?></td>
                                <td><?= $spec['Golongan UKT']; ?></td>
                                <td><?= $spec['Nama Wali']; ?></td>
                                <td class="text-right">Rp <?= number_format($mhs->getTarifUKTNominal(), 0, ',', '.'); ?></td>
                                <td class="text-right tagihan-box">Rp <?= number_format($mhs->hitungTagihanSemester(), 0, ',', '.'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card bidikmisi">
        <div class="card-header">
            <h2>Kategori: Mahasiswa Bidikmisi / KIP-K</h2>
            <span class="badge-count"><?= count($listBidikmisi); ?> Mahasiswa</span>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th class="text-center" width="60">ID</th>
                        <th>NIM</th>
                        <th>Nama Lengkap</th>
                        <th class="text-center">Semester</th>
                        <th>Nomor KIP Kuliah</th>
                        <th class="text-right">Subsidi Saku / Smt</th>
                        <th class="text-right">Total Tagihan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($listBidikmisi)): ?>
                        <tr><td colspan="7" class="text-center">Tidak ada data mahasiswa bidikmisi.</td></tr>
                    <?php else: ?>
                        <?php foreach ($listBidikmisi as $mhs): ?>
                            <?php $spec = $mhs->tampilkanSpesifikasiAkademik(); ?>
                            <tr>
                                <td class="text-center"><?= $mhs->getIdMahasiswa(); ?></td>
                                <td><strong><?= $mhs->getNim(); ?></strong></td>
                                <td><?= $mhs->getNamaMahasiswa(); ?></td>
                                <td class="text-center"><?= $mhs->getSemester(); ?></td>
                                <td><?= $spec['Nomor KIP Kuliah']; ?></td>
                                <td class="text-right">Rp <?= number_format($spec['Dana Saku Subsidi'], 0, ',', '.'); ?></td>
                                <td class="text-right"><span class="status-free">Gratis Ditanggung Negara</span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card prestasi">
        <div class="card-header">
            <h2>Kategori: Mahasiswa Beasiswa Prestasi</h2>
            <span class="badge-count"><?= count($listPrestasi); ?> Mahasiswa</span>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th class="text-center" width="60">ID</th>
                        <th>NIM</th>
                        <th>Nama Lengkap</th>
                        <th class="text-center">Semester</th>
                        <th>Instansi Pemberi Beasiswa</th>
                        <th class="text-center">Syarat IPK</th>
                        <th class="text-right">Tarif Normal</th>
                        <th class="text-right">Total Tagihan (Sisa 25%)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($listPrestasi)): ?>
                        <tr><td colspan="8" class="text-center">Tidak ada data mahasiswa prestasi.</td></tr>
                    <?php else: ?>
                        <?php foreach ($listPrestasi as $mhs): ?>
                            <?php $spec = $mhs->tampilkanSpesifikasiAkademik(); ?>
                            <tr>
                                <td class="text-center"><?= $mhs->getIdMahasiswa(); ?></td>
                                <td><strong><?= $mhs->getNim(); ?></strong></td>
                                <td><?= $mhs->getNamaMahasiswa(); ?></td>
                                <td class="text-center"><?= $mhs->getSemester(); ?></td>
                                <td><?= $spec['Nama Instansi Beasiswa']; ?></td>
                                <td class="text-center"><span class="status-pay"><?= $spec['Minimal IPK Syarat']; ?></span></td>
                                <td class="text-right">Rp <?= number_format($mhs->getTarifUKTNominal(), 0, ',', '.'); ?></td>
                                <td class="text-right tagihan-box" style="color: #27ae60;">Rp <?= number_format($mhs->hitungTagihanSemester(), 0, ',', '.'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>

<?php
// Tutup koneksi database
$db->close();
?>