<?php
// bukutamu.php : memproses dan menyimpan data buku tamu ke file teks

date_default_timezone_set("Asia/Jakarta");
$fileData = "data/bukutamu.txt";

// Halaman ini hanya boleh dibuka lewat pengiriman form (POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// Menghapus spasi berlebih, mengganti pemisah "|" dan
// mengubah baris baru menjadi penanda [br] agar 1 tamu = 1 baris
function bersihkan($teks) {
    $teks = trim($teks);
    $teks = str_replace("|", "/", $teks);
    $teks = str_replace(array("\\r\\n", "\\r", "\\n"), "[br]", $teks);
    return $teks;
}

$nama     = bersihkan($_POST["nama"] ?? "");
$email    = bersihkan($_POST["email"] ?? "");
$komentar = bersihkan($_POST["komentar"] ?? "");

// Validasi data
$error = array();

if ($nama === "") {
    $error[] = "Nama wajib diisi.";
}

if ($email === "") {
    $error[] = "Email wajib diisi.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error[] = "Format email tidak benar.";
}

if ($komentar === "") {
    $error[] = "Komentar wajib diisi.";
}

// Jika tidak ada error, simpan ke file
$berhasil = false;

if (count($error) === 0) {
    if (!is_dir("data")) {
        mkdir("data", 0755, true);
    }

    $tanggal = date("d-m-Y H:i:s");
    $baris = $tanggal . "|" . $nama . "|" . $email . "|" . $komentar . "\\n";

    // Mode 'a' = append: isi lama tetap ada, data baru ditambah di akhir
    $fh = fopen($fileData, "a") or die("File tidak bisa dibuka");
    flock($fh, LOCK_EX);
    fwrite($fh, $baris);
    flock($fh, LOCK_UN);
    fclose($fh);

    $berhasil = true;
}

// Fungsi untuk menampilkan teks dengan aman di HTML
function aman($teks) {
    return nl2br(htmlspecialchars(str_replace("[br]", "\\n", $teks), ENT_QUOTES, "UTF-8"));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Hasil Simpan Buku Tamu</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="kotak">
    <?php if ($berhasil): ?>
      <h1>Terima kasih!</h1>
      <p class="sukses">Data Anda berhasil disimpan.</p>
      <p><b>Nama:</b><br><?php echo aman($nama); ?></p>
      <p><b>Email:</b><br><?php echo aman($email); ?></p>
      <p><b>Komentar:</b><br><?php echo aman($komentar); ?></p>
      <a class="tombol" href="daftartamu.php">Lihat Buku Tamu</a>
    <?php else: ?>
      <h1>Data belum benar</h1>
      <ul class="galat">
        <?php foreach ($error as $pesan): ?>
          <li><?php echo htmlspecialchars($pesan, ENT_QUOTES, "UTF-8"); ?></li>
        <?php endforeach; ?>
      </ul>
      <a class="tombol" href="javascript:history.back()">Kembali ke form</a>
    <?php endif; ?>
  </div>
</body>
</html>
