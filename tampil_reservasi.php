<?php
include 'koneksi.php';

$query = "SELECT 
            reservations.id_reservation,
            reservations.nama_pelanggan,
            services.nama_layanan,
            artists.nama_artist,
            reservations.tanggal_booking,
            reservations.jam_booking,
            reservations.status_pesanan
          FROM reservations
          JOIN services ON reservations.id_service = services.id_service
          JOIN artists ON reservations.id_artist = artists.id_artist
          ORDER BY reservations.tanggal_booking DESC";

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Reservasi Nail Art</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container-list">
    <h2>Daftar Antrian Nail Art</h2>
    
    <a href="tambah_reservasi.php" class="add-link">+ Tambah Reservasi Baru</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Pelanggan</th>
                <th>Layanan</th>
                <th>Artist</th>
                <th>Jadwal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id_reservation']; ?></td>
                <td><strong><?php echo $row['nama_pelanggan']; ?></strong></td>
                <td><?php echo $row['nama_layanan']; ?></td>
                <td><?php echo $row['nama_artist']; ?></td>
                <td><?php echo date('d M Y', strtotime($row['tanggal_booking'])) . "<br>" . $row['jam_booking']; ?></td>
                <td>
                    <span class="status <?php echo $row['status_pesanan']; ?>">
                        <?php echo $row['status_pesanan']; ?>
                    </span>
                </td>
                <td>
                    <a href="edit_reservasi.php?id=<?php echo $row['id_reservation']; ?>" class="btn-action">Edit</a> | 
                    <a href="hapus_reservasi.php?id=<?php echo $row['id_reservation']; ?>" class="btn-action" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html> 