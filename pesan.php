<?php
// ===============================
// DATA LAPANGAN
// ===============================
// Array berisi data lapangan:
// [0] = Nama lapangan
// [1] = Harga sewa per jam
// [2] = Nama file gambar lapangan
$lapangan_data = [
    ["Lapangan Mini Soccer", 350000, "mini-soccer.jpg"],
    ["Lapangan Padel", 160000, "padel.jpg"],
    ["Lapangan Tenis", 200000, "tenis.jpg"]
];

// ===============================
// AMBIL INDEX DARI URL
// ===============================
// Mengambil nilai indexarray dari URL
// Contoh: pesan.php?indexarray=0
// Jika tidak ada, nilainya akan menjadi string kosong
$lapangan = $_GET['indexarray'] ?? '';

// ===============================
// AMBIL DATA LAPANGAN BERDASARKAN INDEX
// ===============================
// Mengambil nama lapangan dari array
$pilihlapangan = $lapangan_data[$lapangan][0];

// Mengambil harga lapangan per jam
$pilihHarga = $lapangan_data[$lapangan][1];

// Mengambil nama file gambar lapangan
$gambar = $lapangan_data[$lapangan][2];

// ===============================
// INISIALISASI VARIABEL
// ===============================
// Biaya admin tetap
$admin = 5000;

// Variabel untuk menyimpan input user
$durasi = '';
$total = 0;
$jam = '';
$nama = '';

// ===============================
// PROSES SAAT TOMBOL HITUNG DIKLIK
// ===============================
if (isset($_POST['hitung'])) {

    // Mengambil data dari form
    $nama     = $_POST['nama'];
    $durasi   = (int) $_POST['durasi']; // dikonversi ke integer
    $tanggal  = $_POST['tanggal'];
    $jam      = $_POST['jam'];

    // Menghitung total biaya:
    // (harga per jam x durasi) + biaya admin
    $total = ($pilihHarga * $durasi) + $admin;
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Booking Lapangan</title>

    <!-- Menggunakan Bootstrap agar tampilan rapi -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container py-5">

    <!-- Judul halaman -->
    <h3 class="text-center mb-4">
        Booking Lapangan - <?= $pilihlapangan ?>
    </h3>

    <div class="row justify-content-center align-items-start mt-4">

        <!-- ===============================
             BAGIAN GAMBAR LAPANGAN
             =============================== -->
        <div class="col-md-4 text-center">
            <!-- Menampilkan gambar lapangan -->
            <img src="img/<?= $gambar ?>" class="img-fluid rounded shadow" style="max-width:300px;">
            <h5 class="mt-3"><?= $pilihlapangan ?></h5>
        </div>

        <!-- ===============================
             FORM PEMESANAN
             =============================== -->
        <div class="col-md-6">
            <form method="post">

                <!-- Input nama pemesan -->
                <label>Nama Pemesan</label>
                <input type="text" name="nama" class="form-control mb-2"
                       value="<?= $nama ?>" required>

                <!-- Input durasi sewa -->
                <label>Durasi Sewa</label>
                <input type="number" name="durasi" class="form-control mb-3"
                       placeholder="Per-Jam" value="<?= $durasi ?>" required>

                <!-- Input tanggal sewa -->
                <label>Tanggal Sewa</label>
                <input type="date" name="tanggal" class="form-control mb-3"
                       value="<?= $_POST['tanggal'] ?? '' ?>">

                <!-- Input jam mulai -->
                <label class="form-label">Jam Mulai</label>
                <input type="time" name="jam" class="form-control mb-3"
                       value="<?= $jam ?>" required>

                <!-- Harga lapangan (readonly / tidak bisa diubah) -->
                <label class="form-label">Harga Awal</label>
                <input type="text" class="form-control mb-3"
                       value="Rp.<?= number_format($pilihHarga, 0, ',', '.') ?>" readonly>

                <!-- Tombol hitung total -->
                <button name="hitung" class="btn btn-primary mt-3">
                    Hitung
                </button>

                <!-- ===============================
                     MENAMPILKAN TOTAL & TOMBOL PESAN
                     =============================== -->
                <?php if ($total > 0) { ?>
                    <div class="alert alert-success mt-3">
                        Total (termasuk Biaya Admin):
                        <b>Rp <?= number_format($total) ?></b>
                    </div>

                    <!-- Tombol pesan -->
                    <button type="button" class="btn btn-success"
                        onclick="
                        alert(
                        'Pesanan Berhasil\n\n' +
                        'Nama Pemesan       : <?= $nama ?>\n' +
                        'Nama Lapangan      : <?= $pilihlapangan ?>\n' +
                        'Tanggal            : <?= $tanggal ?>\n' +
                        'Jam                : <?= $jam ?>\n' +
                        'Durasi             : <?= $durasi ?> Jam\n' +
                        'Harga Awal         : Rp <?= number_format($pilihHarga) ?>\n' +
                        'Biaya Admin        : Rp <?= number_format($admin) ?>\n' +
                        '----------------------------------------\n' +
                        'Total Bayar        : Rp <?= number_format($total) ?>'
                        );
                        // Setelah klik OK, kembali ke halaman index
                        window.location.href = 'index.php';
                        ">
                        Pesan
                    </button>
                <?php } ?>

            </form>
        </div>
    </div>
</div>
</body>
</html>
