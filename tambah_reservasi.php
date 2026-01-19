<?php
include 'koneksi.php';

$query_service = mysqli_query($koneksi, "SELECT * FROM services");
$query_artist  = mysqli_query($koneksi, "SELECT * FROM artists WHERE status_kerja = 'aktif'");

if (isset($_POST['submit'])) {
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $whatsapp = $_POST['no_whatsapp'];
    $service  = $_POST['id_service'];
    $artist   = $_POST['id_artist'];
    $tanggal  = $_POST['tanggal_booking'];
    $jam      = $_POST['jam_booking'];

    $insert = "INSERT INTO reservations (id_service, id_artist, nama_pelanggan, no_whatsapp, tanggal_booking, jam_booking, status_pesanan) 
               VALUES ('$service', '$artist', '$nama', '$whatsapp', '$tanggal', '$jam', 'pending')";

    if (mysqli_query($koneksi, $insert)) {
        echo "<script>alert('Berhasil!'); window.location='tampil_reservasi.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
    <h2>Booking Baru</h2>
    <form action="" method="POST">
        <label>Nama Pelanggan</label>
        <input type="text" name="nama_pelanggan" required>
        <label>WhatsApp</label>
        <input type="text" name="no_whatsapp" required>
        <label>Layanan</label>
        <select name="id_service" required>
            <option value="">-- Pilih Layanan --</option>
            <?php while($s = mysqli_fetch_assoc($query_service)) { ?>
                <option value="<?= $s['id_service']; ?>"><?= $s['nama_layanan']; ?></option>
            <?php } ?>
        </select>
        <label>Artist</label>
        <select name="id_artist" required>
            <option value="">-- Pilih Artist --</option>
            <?php while($a = mysqli_fetch_assoc($query_artist)) { ?>
                <option value="<?= $a['id_artist']; ?>"><?= $a['nama_artist']; ?></option>
            <?php } ?>
        </select>
        <label>Tanggal</label>
        <input type="date" name="tanggal_booking" min="<?= date('Y-m-d'); ?>" required>
        <label>Jam</label>
        <input type="time" name="jam_booking" required>
        <button type="submit" name="submit">Simpan Reservasi</button>
        <a href="tampil_reservasi.php" style="display:block; text-align:center; margin-top:10px; color:#be185d; text-decoration:none;">Kembali</a>
    </form>
</div>
</body>
</html>