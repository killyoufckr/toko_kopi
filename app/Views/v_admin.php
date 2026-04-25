<?php
// =========================================================================
// DATA DUMMY (Nantinya data ini dikirim dari Controller melalui $data)
// =========================================================================

// Ringkasan Hari Ini
$reservasiHariIni = 15;
$totalTamuHariIni = 42;

// Data Grafik 7 Hari Terakhir
$chartLabels = ['20 Mei', '21 Mei', '22 Mei', '23 Mei', '24 Mei', '25 Mei', '26 Mei'];
$chartData = [10, 15, 8, 20, 25, 15, 30]; // Jumlah Reservasi

// Data Top 5 Meja Terfavorit
$rankingMeja = [
    ['no_meja' => 'Meja 12 (VIP)', 'jumlah_booking' => 45],
    ['no_meja' => 'Meja 05', 'jumlah_booking' => 38],
    ['no_meja' => 'Meja 08 (Outdoor)', 'jumlah_booking' => 30],
    ['no_meja' => 'Meja 02', 'jumlah_booking' => 25],
    ['no_meja' => 'Meja 15', 'jumlah_booking' => 20],
];

// Data Tabel Riwayat / Laporan Reservasi
$historyData = [
    ['nama' => 'Brandon Jacob', 'waktu' => '18:00', 'no_meja' => '2', 'kapasitas' => '4', 'tanggal' => '2026-05-25'],
    ['nama' => 'Bridie Kessler', 'waktu' => '19:30', 'no_meja' => '35', 'kapasitas' => '8', 'tanggal' => '2026-12-05'],
    ['nama' => 'Ashleigh Langosh', 'waktu' => '12:00', 'no_meja' => '45', 'kapasitas' => '2', 'tanggal' => '2026-08-12'],
    ['nama' => 'Angus Grady', 'waktu' => '20:00', 'no_meja' => '34', 'kapasitas' => '6', 'tanggal' => '2026-06-11'],
    ['nama' => 'Raheem Lehner', 'waktu' => '17:00', 'no_meja' => '47', 'kapasitas' => '10', 'tanggal' => '2026-04-19'],
];
?>

<?= $this->extend('layout') ?>
<?= $this->section('content_admin') ?>

<div class="pagetitle mb-4">
    <h1>Dashboard & Laporan Reservasi</h1>
</div>

<section class="section dashboard">

    <div class="row">
        <div class="col-xxl-6 col-md-6">
            <div class="card info-card">
                <div class="card-body">
                    <h5 class="card-title">Reservasi <span>| Hari Ini</span></h5>
                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary text-white"
                            style="width: 60px; height: 60px; font-size: 28px;">
                            <i class="bi bi-journal-check"></i>
                        </div>
                        <div class="ps-3">
                            <h6 class="mb-0 fw-bold" style="font-size: 28px;"><?= $reservasiHariIni ?> <span
                                    class="text-muted small pt-2 ps-1">Booking</span></h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-6 col-md-6">
            <div class="card info-card">
                <div class="card-body">
                    <h5 class="card-title">Total Tamu <span>| Hari Ini</span></h5>
                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-success text-white"
                            style="width: 60px; height: 60px; font-size: 28px;">
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="ps-3">
                            <h6 class="mb-0 fw-bold" style="font-size: 28px;"><?= $totalTamuHariIni ?> <span
                                    class="text-muted small pt-2 ps-1">Orang</span></h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Statistik Reservasi <span>| 7 Hari Terakhir</span></h5>
                    <canvas id="reservasiChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Meja Terfavorit <span>| Bulan Ini</span></h5>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($rankingMeja as $idx => $meja): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-primary rounded-pill me-2"><?= $idx + 1 ?></span>
                                    <?= $meja['no_meja'] ?>
                                </div>
                                <span class="badge bg-success rounded-pill"><?= $meja['jumlah_booking'] ?> Kali</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Filter Laporan Reservasi</h5>
                    <form method="GET" class="row g-3 align-items-end">

                        <div class="col-md-3">
                            <label class="form-label">Bulan</label>
                            <select name="bulan" class="form-select">
                                <option value="all">Semua Bulan</option>
                                <option value="01">Januari</option>
                                <option value="02">Februari</option>
                                <option value="05" selected>Mei</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Tahun</label>
                            <select name="tahun" class="form-select">
                                <option value="2026" selected>2026</option>
                                <option value="2025">2025</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Cari Nama/Meja</label>
                            <input type="text" class="form-control" name="keyword" placeholder="Masukkan kata kunci...">
                        </div>

                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>
                                Terapkan</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title">Rincian Data Reservasi</h5>
                        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-printer"></i> Cetak PDF
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped datatable">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Waktu Tersedia</th>
                                    <th scope="col">No Meja Tersedia</th>
                                    <th scope="col">Kapasitas</th>
                                    <th scope="col">Tanggal Tersedia</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                foreach ($historyData as $row): ?>
                                    <tr>
                                        <th scope="row"><?= $no++ ?></th>
                                        <td class="fw-bold"><?= $row['nama'] ?></td>
                                        <td><?= $row['waktu'] ?></td>
                                        <td><span class="badge bg-secondary">Meja <?= $row['no_meja'] ?></span></td>
                                        <td><?= $row['kapasitas'] ?> Orang</td>
                                        <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const ctx = document.getElementById('reservasiChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar', // Bisa diganti 'line'
            data: {
                labels: <?= json_encode($chartLabels) ?>,
                datasets: [{
                    label: 'Jumlah Reservasi',
                    data: <?= json_encode($chartData) ?>,
                    backgroundColor: 'rgba(13, 110, 253, 0.7)', // Warna Primary Bootstrap
                    borderColor: '#0d6efd',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    });
</script>

<?= $this->endSection() ?>