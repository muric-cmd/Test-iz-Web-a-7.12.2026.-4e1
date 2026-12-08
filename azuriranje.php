<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Azuriranje</title>
</head>
<body>
    <form method="post">
        ID ucenika za update<br>
        <input type="text" name="id"><br>
        IME<br>
        <input type="text" name="ime"><br>
        PREZIME<br>
        <input type="text" name="prezime"><br>
        DATUM<br>
        <input type="text" name="datum"><br><br>
        <input type="submit" value="Azuriraj" name="dugme">
    </form>
</body>
</html>

<?php

if(isset($_POST['dugme'])) {
    include "konekcija.php";
    $id = $_POST['id'];
    $ime = $_POST['ime'];
    $prezime = $_POST['prezime'];
    $datum = $_POST['datum'];

    // kreiranje upita
    $upit="UPDATE ucenik SET ime = '$ime', prezime = '$prezime', datum = '$datum' WHERE(id='$id')";
    if($konekcija->query($upit)) echo "Podaci su azurirani!";
    else echo "Greska: " . $konekcija->error;

    $konekcija->close();
}

?>