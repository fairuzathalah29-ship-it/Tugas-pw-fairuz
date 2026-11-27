<?php
$fh = fopen("buah.txt", 'a') or die("File tidak bisa dibuka");
fwrite($fh, "\\nAnggur");
fwrite($fh, "\\nNanas");
fclose($fh);
?>