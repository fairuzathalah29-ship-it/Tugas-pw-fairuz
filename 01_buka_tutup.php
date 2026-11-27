<?php
$nama_file = "test.txt";
$fh = fopen($nama_file, 'r') or die("File tidak bisa dibuka");
fclose($fh);
?>