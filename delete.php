<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Azuriranje</title>
</head>
<body>
    <form method="post">
        ID ucenika za brisanje<br>
        <input type="text" name="id"><br><br>
        <input type="submit" value="Brisi" name="dugme">
    </form>
</body>
</html>

<?php

if(isset($_POST['dugme'])) {
    include "konekcija.php";
    $id = $_POST['id'];

    // kreiranje upita
    $upit="DELETE FROM ucenik WHERE (id='$id')";
    if($konekcija->query($upit)) echo "Podaci su obrisani!";
    else echo "Greska: " . $konekcija->error;

    $konekcija->close();
}

?>