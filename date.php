<?php
date_default_timezone_set("Asia/Kolkata");

echo "<pre>";

print_r(getdate());

$d = getdate();

echo $d['mday'];

?>