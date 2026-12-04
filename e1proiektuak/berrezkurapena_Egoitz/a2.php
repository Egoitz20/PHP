<?php

require_once "db.php";

$db = new DB;
$bideojokoak = $db->selectAll();

$generoEstatistikak = [
    'Ekintza' => ['kopurua' => 0, 'batazBestekoPuntuazioa' => 0.0],
    'RPG' => ['kopurua' => 0, 'batazBestekoPuntuazioa' => 0.0],
    'Kirolak' => ['kopurua' => 0, 'batazBestekoPuntuazioa' => 0.0],
    'Estrategia' => ['kopurua' => 0, 'batazBestekoPuntuazioa' => 0.0]
];
?>
<!DOCTYPE html>
<html lang="eu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A2</title>
</head>

<body>
    <h1>Bideojoko zerrenda</h1>
    <table border=1>
        <tr>
            <th>Izenburua</th>
            <th>Generoa</th>
            <th>Urtea</th>
            <th>Prezioa</th>
            <th>Puntuazioa</th>
        </tr>
        <?php
        foreach ($bideojokoak as $b) {
            echo "<tr>";
            echo "<td>" . $b['izenburua'] . "</td>";
            echo "<td>" . $b['generoa'] . "</td>";
            echo "<td>" . $b['urtea'] . "</td>";
            echo "<td>" . $b['prezioa'] . "</td>";
            echo "<td>" . $b['puntuazioa'] . "</td>";
            echo "</tr>";
        }
        ?>

    </table>
    <h1>Estatistikak</h1>

    <p>Ekintza</p>
    <ul>

        <?php
        /* foreach ($generoEstatistikak as $ge) {
            if ($generoEstatistikak['Ekintza']) {
                echo "<li>" . $ge['kopurua'] . "</li>";
                echo "<li>" . $ge['batazBestekoPuntuazioa'] . "</li>";
            }
        }

        */

        ?>

    </ul>

    <p>RPG</p>

    <p>Kirolak</p>

    <p>Estrategia</p>


</body>

</html>