<?php
$fh = fopen("testFile.txt", 'w') or die("File gagal dibuka");
fwrite($fh, "Hallo Amalia... \\n");
fwrite($fh, "Hallo Faza dan Nada... \\n");
fclose($fh);
?>