<?php
// daftartamu.php : membaca file teks lalu menampilkan seluruh isi buku tamu

$fileData = "data/bukutamu.txt";
$daftar = array();

if (file_exists($fileData)) {
    $fh = fopen($fileData, "r") or die("File tidak bisa dibuka");

    while (!feof($fh)) {
        $baris = trim(fgets($fh)); // baca satu baris

        if ($baris === "") {
            continue;
        }

        $bagian = explode("|", $baris, 4); // pecah menjadi 4 bagian

        if (count($bagian) === 4) {
            $daftar[] = array(
                "tanggal" => $bagian[0],
                "nama" => $bagian[1],
                "email" => $bagian[2],
                "komentar" => $bagian[3]
            );
        }
    }

    fclose($fh);
}

$daftar = array_reverse($daftar); // tamu terbaru tampil paling atas

function aman($teks) {
    return nl2br(htmlspecialchars(str_replace("[br]", "\\n", $teks), ENT_QUOTES, "UTF-8"));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Buku Tamu</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="kotak">
    <h1>Daftar Buku Tamu</h1>
    <p class="sub">Jumlah tamu: <b><?php echo count($daftar); ?></b></p>
    <a class="tombol" href="index.html">+ Isi Buku Tamu</a>

    <?php if (count($daftar) === 0): ?>
      <p class="kosong">Belum ada tamu. Jadilah yang pertama!</p>
    <?php else: ?>
      <?php foreach ($daftar as $tamu): ?>
        <div class="kartu">
          <div class="atas">
            <b><?php echo aman($tamu["nama"]); ?></b>
            <span><?php echo htmlspecialchars($tamu["tanggal"], ENT_QUOTES, "UTF-8"); ?></span>
          </div>
          <div class="surel"><?php echo aman($tamu["email"]); ?></div>
          <p><?php echo aman($tamu["komentar"]); ?></p>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</body>
</html>
