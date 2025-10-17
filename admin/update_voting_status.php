<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    die("Akses ditolak!");
}

$ruangan_id = intval($_POST['ruangan_id']);

// 1️⃣ — Cek dulu apakah ruangan ini sudah melewati waktu tutup
date_default_timezone_set('Asia/Jakarta'); // pastikan zona waktu benar
$cek_ruangan = mysqli_query($conn, "SELECT waktu_tutup FROM ruangan WHERE id=$ruangan_id");
$ruangan = mysqli_fetch_assoc($cek_ruangan);

if ($ruangan && !empty($ruangan['waktu_tutup'])) {
    $waktu_tutup = strtotime($ruangan['waktu_tutup']);
    $waktu_sekarang = time();

    // Jika waktu sekarang >= waktu_tutup → ubah otomatis jadi "berhenti"
    if ($waktu_sekarang >= $waktu_tutup) {
        mysqli_query($conn, "UPDATE ruangan SET status_voting='berhenti' WHERE id=$ruangan_id");
    }
}

// 2️⃣ — Update status voting manual (jika admin ubah dari form)
if (isset($_POST['status'])) {
    $status = $_POST['status'] == 'aktif' ? 'aktif' : 'berhenti';
    mysqli_query($conn, "UPDATE ruangan SET status_voting='$status' WHERE id=$ruangan_id");
}

// 3️⃣ — Update waktu tutup (kalau admin set dari form)
if (isset($_POST['set_waktu']) && !empty($_POST['waktu_tutup'])) {
    $waktu = date('Y-m-d H:i:s', strtotime($_POST['waktu_tutup']));
    mysqli_query($conn, "UPDATE ruangan SET waktu_tutup='$waktu' WHERE id=$ruangan_id");
}

// 4️⃣ — Pastikan update terakhir cek otomatis juga (bila voting sudah waktunya tutup)
mysqli_query($conn, "
    UPDATE ruangan 
    SET status_voting = CASE 
        WHEN waktu_tutup IS NOT NULL AND NOW() >= waktu_tutup THEN 'berhenti'
        ELSE status_voting
    END
    WHERE id = $ruangan_id
");

header("Location: ruangan.php");
exit;
?>
