<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Azuriranje</title>
</head>
<body>
    <form method="post">
        Procitaj sve podatke iz tabele:
        <input type="submit" value="Brisi" name="dugme">
        <hr>
    </form>
</body>
</html>

<?php

if(isset($_POST['dugme'])) {
    include "konekcija.php";
    
    echo "<table border='1'";
    echo "<tr><th>id</th><th>ime</th><th>prezime</th><th>datum</th></tr>";
    $upit = "SELECT * FROM ucenik";
    $rezultat = $konekcija->query($upit);
    if($rezultat->num_rows > 0) {
        while($niz = $rezultat->fetch_assoc()) {
            echo "<tr>
            <td>" . $niz['id'] . "</td>
            <td>" . $niz['ime'] . "</td>
            <td>" . $niz['prezime'] . "</td>
            <td>" . $niz['datum'] . "</td>
            </tr>";
        }
    }

    echo "</table>";

    $konekcija->close();
}

?>