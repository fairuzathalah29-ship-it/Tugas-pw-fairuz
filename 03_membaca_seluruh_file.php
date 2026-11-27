<?php
$fh = fopen("test.txt", 'r');
$data = fread($fh, filesize("test.txt"));
fclose($fh);
echo $data;
?>