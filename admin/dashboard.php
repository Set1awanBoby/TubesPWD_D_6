<?php
require_once __DIR__ . "/../includes/init.php";
wajib_admin();

global $koneksi;
// hitung_baris() memakai mysqli_num_rows untuk menghitung baris hasil SELECT
$n_homestay  = hitung_baris("SELECT id_homestay FROM homestay");
$n_pengguna  = hitung_baris("SELECT id_user FROM users WHERE role='user'");
$n_reservasi = hitung_baris("SELECT id_reservasi FROM reservasi");
$n_menunggu  = hitung_baris("SELECT id_reservasi FROM reservasi WHERE status='menunggu'");
$n_verifikasi = hitung_baris("SELECT id_pembayaran FROM pembayaran WHERE status_verifikasi='menunggu'");

$query = "SELECT r.*, u.nama_lengkap, h.nama_homestay
          FROM reservasi r
          JOIN users u ON u.id_user = r.id_user
          JOIN homestay h ON h.id_homestay = r.id_homestay
          ORDER BY r.created_at DESC LIMIT 5";
$result = mysqli_query($koneksi, $query);

$judul = "Dashboard Admin";

?>
<h2>Dashboard admin</h2>
<div class="kartu-angka">
    <div class="angka"><strong><?php echo e($n_homestay); ?></strong>Homestay</div>
    <div class="angka"><strong><?php echo e($n_pengguna); ?></strong>Pengguna terdaftar</div>
    <div class="angka"><strong><?php echo e($n_reservasi); ?></strong>Total reservasi</div>
    <div class="angka"><strong><?php echo e($n_menunggu); ?></strong>Menunggu konfirmasi</div>
    <div class="angka"><strong><?php echo e($n_verifikasi); ?></strong>Bukti bayar perlu diperiksa</div>
</div>

<h3>Reservasi terbaru</h3>
<?php if (mysqli_num_rows($result) == 0): ?>
    <p>Belum ada reservasi.</p>
<?php else: ?>
    <div class="tabel-bungkus">
        <table>
            <tr>
                <th>Pemesan</th>
                <th>Homestay</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
            <?php while ($r = mysqli_fetch_array($result, MYSQLI_ASSOC)): ?>
                <tr>
                    <td><?php echo e($r["nama_lengkap"]); ?></td>
                    <td><?php echo e($r["nama_homestay"]); ?></td>
                    <td><?php echo tanggal_indo($r["tgl_checkin"]); ?></td>
                    <td><?php echo tanggal_indo($r["tgl_checkout"]); ?></td>
                    <td><?php echo rupiah($r["total_harga"]); ?></td>
                    <td><span class="status status-<?php echo e($r["status"]); ?>"><?php echo e(label_status($r["status"])); ?></span></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
<?php endif; ?>
<p><a class="tombol" href="reservasi.php">Kelola semua reservasi</a></p>