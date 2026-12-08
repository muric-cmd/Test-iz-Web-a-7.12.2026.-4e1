<?php

$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'kontrolni';

// kreiranje konekcije
$konekcija = new mysqli($servername, $username, $password, $dbname);

// provera konekcije
if($konekcija->connect_error) {
    die("Greska: " . $konecija->connect_error);
}

?>