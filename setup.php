<?php

$servername = 'localhost';
$username = 'root';
$password = '';

$konekcija = new mysqli($servername, $username, $password);

if ($konekcija->connect_error) {
    die("Greska pri konekciji: " . $konekcija->connect_error);
}

$upitBaza = "CREATE DATABASE IF NOT EXISTS kontrolni
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci";

if (!$konekcija->query($upitBaza)) {
    die("Greska pri kreiranju baze: " . $konekcija->error);
}

if (!$konekcija->select_db('kontrolni')) {
    die("Greska pri izboru baze: " . $konekcija->error);
}

$upitTabela = "CREATE TABLE IF NOT EXISTS ucenik (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ime VARCHAR(100) NOT NULL,
    prezime VARCHAR(100) NOT NULL,
    datum DATE NOT NULL
)";

if (!$konekcija->query($upitTabela)) {
    die("Greska pri kreiranju tabele: " . $konekcija->error);
}

echo "Baza 'kontrolni' i tabela 'ucenik' su spremne.";

$konekcija->close();

?>