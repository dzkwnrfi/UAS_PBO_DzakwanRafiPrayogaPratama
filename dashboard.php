<?php

require_once 'koneksi.php';

// 1. Instansiasi Koneksi Database
$koneksiObj = new Database();
$db = $koneksiObj->getConnection();

// 2. Query Agregasi Dinamis untuk Widget
$totalMhs = $db->query("SELECT COUNT(*) as total FROM tabel_mahasiswa")->fetch_assoc()['total'];
$totalMandiri = $db->query("SELECT COUNT(*) as total FROM tabel_mahasiswa WHERE jenis_pembayaran = 'Mandiri'")->fetch_assoc()['total'];
$totalBidikmisi = $db->query("SELECT COUNT(*) as total FROM tabel_mahasiswa WHERE jenis_pembayaran = 'Bidikmisi'")->fetch_assoc()['total'];
$totalPrestasi = $db->query("SELECT COUNT(*) as total FROM tabel_mahasiswa WHERE jenis_pembayaran = 'prestasi'")->fetch_assoc()['total'];
$totalSubsidi = $db->query("SELECT SUM(dana_aku_subsidi) as total_subsidi FROM tabel_mahasiswa WHERE jenis_pembayaran = 'Bidikmisi'")->fetch_assoc()['total_subsidi'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Analisis Keuangan UKT</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; }
        body { background-color: #f4f6f9; color: #333; padding: 30px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #e2e8f0; }
        .header h1 { color: #1a202c; font-size: 28px; }
        .header p { color: #718096; font-size: 14px; margin-top: 5px; }
        
        /* Grid Widget */
        .widgets-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .widget-card { background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); border-top: 4px solid #cbd5e0; transition: transform 0.2s; }
        .widget-card:hover { transform: translateY(-3px); }
        .widget-card.total { border-top-color: #4a5568; }
        .widget-card.mandiri { border-top-color: #3182ce; }
        .widget-card.bidikmisi { border-top-color: #38a169; }
        .widget-card.prestasi { border-top-color: #dd6b20; }
        .widget-title { font-size: 12px; text-transform: uppercase; color: #a0aec0; font-weight: 600; letter-spacing: 0.5px; }
        .widget-value { font-size: 24px; font-weight: 700; color: #2d3748; margin-top: 10px; }
        .widget-sub { font-size: 12px; color: #718096; margin-top: 5px; }

        /* Panel Navigasi */
        .navigation-panel { background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .navigation-panel h3 { font-size: 16px; color: #2d3748; margin-bottom: 10px; }
        .navigation-panel p { font-size: 14px; color: #718096; margin-bottom: 20px; }
        .btn { display: inline-block; padding: 12px 24px; background-color: #3182ce; color: white; text-decoration: none; border-radius: 6px; font-size: 14px; font-weight: 600; transition: background 0.2s; }
        .btn:hover { background-color: #2b6cb0; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Dashboard Analisis Keuangan UKT</h1>
        <p>Panel Utama Pemantauan Anggaran Dinamis Mahasiswa Terpusat</p>
    </div>

    <div class="widgets-grid">
        <div class="widget-card total">
            <div class="widget-title">Total Registrasi</div>
            <div class="widget-value"><?= $totalMhs; ?> <span style="font-size: 14px; font-weight: normal; color:#718096;">Mhs</span></div>
            <div class="widget-sub">Keseluruhan jalur masuk</div>
        </div>
        <div class="widget-card mandiri">
            <div class="widget-title">Jalur Mandiri</div>
            <div class="widget-value"><?= $totalMandiri; ?> <span style="font-size: 14px; font-weight: normal; color:#718096;">Mhs</span></div>
            <div class="widget-sub">Mengisi Wali & Golongan</div>
        </div>
        <div class="widget-card bidikmisi">
            <div class="widget-title">Jalur Bidikmisi</div>
            <div class="widget-value"><?= $totalBidikmisi; ?> <span style="font-size: 14px; font-weight: normal; color:#718096;">Mhs</span></div>
            <div class="widget-sub">Bebas UKT penuh</div>
        </div>
        <div class="widget-card prestasi">
            <div class="widget-title">Jalur Prestasi</div>
            <div class="widget-value"><?= $totalPrestasi; ?> <span style="font-size: 14px; font-weight: normal; color:#718096;">Mhs</span></div>
            <div class="widget-sub">Potongan Beasiswa 75%</div>
        </div>
        <div class="widget-card bidikmisi">
            <div class="widget-title">Alokasi Subsidi Saku</div>
            <div class="widget-value" style="font-size: 20px;">Rp <?= number_format($totalSubsidi, 0, ',', '.'); ?></div>
            <div class="widget-sub">Total saku KIP-K tersalurkan</div>
        </div>
    </div>

    <div class="navigation-panel">
        <h3>Eksplorasi Data Rinci</h3>
        <p>Akses lembar operasional terklasifikasi untuk melihat rincian instansiasi objek, data wali, nomor KIP-K, dan IPK minimum bersyarat.</p>
        <a href="view.php" class="btn">Buka Tampilan Rincian Kategori (view.php)</a>
    </div>
</div>

</body>
</html>
<?php $db->close(); ?>