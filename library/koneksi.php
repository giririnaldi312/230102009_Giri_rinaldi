<?php
$myHost = "localhost";
$myUser = "root";
$myPass = "";
$myDb   = "230102009_giri_rinaldi";

# Konek ke Web Server Lokal
$koneksidb = mysql_connect($myHost, $myUser, $myPass);
if (! $koneksidb) {
    echo "Failed Connection !";
}

# Memilih database pd MySql Server
mysql_select_db($myDb) or die("Database not Found !");
