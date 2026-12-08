<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upis</title>
</head>
<body>
    <form method="post">
        IME<br>
        <input type="text" name="ime"><br>
        PREZIME<br>
        <input type="text" name="prezime"><br>
        DATUM<br>
        <input type="text" name="datum"><br><br>
        <input type="submit" value="Upisi" name="dugme">
    </form>
</body>
</html>

<?php

if(isset($_POST['dugme'])) {
    include "konekcija.php";
    $ime = $_POST['ime'];
    $prezime = $_POST['prezime'];
    $datum = $_POST['datum'];

    // kreiranje upita
    $upit="INSERT INTO ucenik(ime,prezime,datum) VALUES('$ime', '$prezime', '$datum')";
    if($konekcija->query($upit)) echo "Podaci su upisani!";
    else echo "Greska: " . $konekcija->error;

    $konekcija->close();
}

?>