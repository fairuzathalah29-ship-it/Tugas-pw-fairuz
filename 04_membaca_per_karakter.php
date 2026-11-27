<?php
$fh = fopen("test.txt", 'r');
while (!feof($fh)) {
    echo fgetc($fh);
}
fclose($fh);
?>