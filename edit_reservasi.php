<?php
include 'koneksi.php';


if (!isset($_GET['id'])) {
    header("Location: tampil_reservasi.php");
    exit;
}

$id = $_GET['id'];
$result = mysqli_query($koneksi, "SELECT * FROM reservations WHERE id_reservation = '$id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Data tidak ditemukan!");
}

$query_service = mysqli_query($koneksi, "SELECT * FROM services");
$query_artist  = mysqli_query($koneksi, "SELECT * FROM artists WHERE status_kerja = 'aktif'");

if (isset($_POST['update'])) {
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $whatsapp = $_POST['no_whatsapp'];
    $service  = $_POST['id_service'];
    $artist   = $_POST['id_artist'];
    $tanggal  = $_POST['tanggal_booking'];
    $jam      = $_POST['jam_booking'];
    $status   = $_POST['status_pesanan'];

    $update = "UPDATE reservations SET id_service='$service', id_artist='$artist', nama_pelanggan='$nama', 
               no_whatsapp='$whatsapp', tanggal_booking='$tanggal', jam_booking='$jam', status_pesanan='$status' 
               WHERE id_reservation='$id'";

    if (mysqli_query($koneksi, $update)) {
        echo "<script>alert('Update Berhasil!'); window.location='tampil_reservasi.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
    <h2>Edit Booking</h2>
    <form action="" method="POST">
        <label>Nama</label>
        <input type="text" name="nama_pelanggan" value="<?= $row['nama_pelanggan']; ?>" required>
        <label>WhatsApp</label>
        <input type="text" name="no_whatsapp" value="<?= $row['no_whatsapp']; ?>" required>
        <label>Layanan</label>
        <select name="id_service" required>
            <?php while($s = mysqli_fetch_assoc($query_service)) { ?>
                <option value="<?= $s['id_service']; ?>" <?= ($s['id_service'] == $row['id_service']) ? 'selected' : ''; ?>><?= $s['nama_layanan']; ?></option>
            <?php } ?>
        </select>
        <label>Artist</label>
        <select name="id_artist" required>
            <?php while($a = mysqli_fetch_assoc($query_artist)) { ?>
                <option value="<?= $a['id_artist']; ?>" <?= ($a['id_artist'] == $row['id_artist']) ? 'selected' : ''; ?>><?= $a['nama_artist']; ?></option>
            <?php } ?>
        </select>
        <label>Tanggal</label>
        <input type="date" name="tanggal_booking" value="<?= $row['tanggal_booking']; ?>" required>
        <label>Jam</label>
        <input type="time" name="jam_booking" value="<?= $row['jam_booking']; ?>" required>
        <label>Status</label>
        <select name="status_pesanan">
            <option value="pending" <?= $row['status_pesanan'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
            <option value="confirmed" <?= $row['status_pesanan'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
            <option value="completed" <?= $row['status_pesanan'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
        </select>
        <button type="submit" name="update">Update Data</button>
        <a href="tampil_reservasi.php" style="display:block; text-align:center; margin-top:10px; color:#be185d; text-decoration:none;">Batal</a>
    </form>
</div>
</body>
</html>