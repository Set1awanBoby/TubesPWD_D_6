<?php
require __DIR__ . "/../database/koneksi.php";
// Mengamankan teks sebelum dicetak ke HTML
function e($teks)
{
    return htmlspecialchars((string)$teks);
}

function sudah_login()
{
    return isset($_SESSION["id_user"]);
}

function wajib_login()
{
    if (!sudah_login()) {
        header("Location: " . BASE_URL . "/auth/login.php");
        exit;
    }
}

function wajib_admin()
{
    wajib_login();
    if ($_SESSION["role"] != "admin") {
        header("Location: " . BASE_URL . "/beranda.php");
        exit;
    }
}

function simpan_foto($berkas, $folder, $awalan)
{
    if (!isset($berkas) || $berkas["error"] == UPLOAD_ERR_NO_FILE) {
        return array(null, null); // user tidak memilih file foto sama sekali
    }
    if ($berkas["error"] != UPLOAD_ERR_OK) {
        return array(null, "Upload foto gagal."); // gagal upload
    }
    if ($berkas["size"] > 2 * 1024 * 1024) {
        return array(null, "Ukuran foto maksimal 2 MB."); // ukuran lebih dari 2 MB
    }
    $info = getimagesize($berkas["tmp_name"]); // menyimpan hasil pemeriksaan struktur fisik file sementara yang sedang diunggah
    $boleh = array("image/jpeg" => "jpg", "image/png" => "png");
    if ($info === false || !isset($boleh[$info["mime"]])) { // info["mime"] isinya seperti image.jpeg
        return array(null, "Foto harus berformat JPG atau PNG.");
    }
    $nama = $awalan . "." . $boleh[$info["mime"]]; // membuat nama file baru agar unique
    // dengan user + %id . "_" . time() detik waktu saat ini . "_" . angka random 100 sampai 999 . "." ekstensi file (.jpg) 

    $tujuan = __DIR__ . "/../uploads/" . $folder . "/" . $nama; // directory lengkap file akan disimpan
    if (!move_uploaded_file($berkas["tmp_name"], $tujuan)) { // memindahkan file sementara ke directory tujuan
        return array(null, "Foto gagal disimpan di server.");
    }
    return array($nama, null); // Jika berhasil dipindah, kembalikan nama file baru dan error = null
}

function hapus_foto($folder, $nama)
{
    if ($nama) { // Cek apakah ada nama file yang dikirim (bukan kosong atau null)
        $path = __DIR__ . "/../uploads/" . $folder . "/" . $nama; // lokasi file fisik tersebut
        if (is_file($path)) { // Pastikan alamat tersebut benar-benar merujuk ke sebuah FILE (bukan folder) dan memang ada
            unlink($path); // Hapus file tersebut secara permanen dari komputer/server
        }
    }
}

function url_foto($folder, $nama)
{
    if ($nama) {
        return BASE_URL . "/uploads/" . $folder . "/" . $nama; // lokasi file fisik
    }
    return null;
}

function tanggal_valid($tgl)
{
    // pecah teks "2026-11-22" menjadi 3 bagian: [0]=tahun, [1]=bulan, [2]=hari
    $bagian = explode("-", $tgl);

    // pastikan jumlah bagiannya ada 3
    if (count($bagian) != 3) {
        return false;
    }

    // cek tanggal di kalender: checkdate(bulan, hari, tahun)
    return checkdate((int)$bagian[1], (int)$bagian[2], (int)$bagian[0]);
}

function hitung_malam($masuk, $keluar)
{
    $detik_masuk  = strtotime($masuk);
    $detik_keluar = strtotime($keluar);
    $selisih_detik = $detik_keluar - $detik_masuk;

    return round($selisih_detik / 86400);
}

function rupiah($angka)
{
    return "Rp " . number_format((float)$angka, 0, ",", ".");
}

function format_jarak($km)
{
    // sprintf("%.1F", $km): Membulatkan angka menjadi 1 angka desimal dengan pemisah titik (contoh: 2.3489 menjadi "2.3").
    return sprintf("%.1F", $km) . " km";
}

function tanggal_indo($tgl)
{
    return date("d-m-Y", strtotime($tgl));
}

function label_status($status)
{
    switch ($status) {
        case "menunggu":
            return "Menunggu konfirmasi";
        case "dikonfirmasi":
            return "Dikonfirmasi";
        case "dibatalkan":
            return "Dibatalkan";
        default:
            return $status;
    }
}

function label_bayar($status)
{
    switch ($status) {
        case "menunggu":
            return "Menunggu verifikasi";
        case "valid":
            return "Pembayaran valid";
        case "ditolak":
            return "Pembayaran ditolak";
        default:
            return "Belum dibayar";
    }
}

function boleh_ulasan($status, $tgl_checkout)
{
    return $status == "dikonfirmasi" && $tgl_checkout <= date("Y-m-d");
}
