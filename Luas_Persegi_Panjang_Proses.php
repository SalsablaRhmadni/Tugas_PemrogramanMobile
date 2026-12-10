<?php

$p = $_POST['panjang'];
$l = $_POST['lebar'];

$luas = $p * $l;

echo"<h1>Menghitung luas Persegi Panjang</h1>";
echo"Lebar: $l<br>";
echo"Panjang: $p<br>";
echo"Luasnya adalah: $luas<br>";
?>