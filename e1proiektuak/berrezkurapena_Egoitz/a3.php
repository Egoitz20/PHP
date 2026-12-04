<?php
require_once "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $izenburua = trim($_POST['izenburua']);
    $generoa = trim($_POST['generoa']);
    $urtea = trim($_POST['urtea']);
    $prezioa = trim($_POST['prezioa']);
    $puntuazioa = trim($_POST['puntuazioa']);

    $errore = "";
    $emaitzaOna = "";

    if (empty($izenburua) || empty($generoa) || empty($urtea) || empty($prezioa) || empty($puntuazioa)) {
        $errore = "Eremu guztiak bete behar dira!";
    } else {
        $db = new DB;
        $txertaketa = $db->insert($izenburua, $generoa, $urtea, $prezioa, $puntuazioa);
        $emaitzaOna = "Eremuak ondo txertatu dira! Bideoko ID da: " . $txertaketa;
    }
}

?>

<!DOCTYPE html>
<html lang="eu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A3</title>
</head>

<body>
    <h1>Gehitu bideojokoa</h1>

    <div>
        <?php
        if (!empty($errore)) {
            echo $errore;
        }

        if (!empty($emaitzaOna)) {
            echo $emaitzaOna;
        };
        ?>

    </div>

    <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
        <label>Izenburua: </label>
        <input type="text" name="izenburua"><br>

        <label>Generoa: </label>
        <select name="generoa">
            <option value="Ekintza">Ekintza</option>
            <option value="RPG">RPG</option>
            <option value="Kirolak">Kirolak</option>
            <option value="Estrategia">Estrategia</option>
        </select><br>

        <label>Urtea: </label>
        <input type="text" name="urtea"><br>

        <label>Prezioa: </label>
        <input type="text" name="prezioa"><br>

        <label>Puntuazioa: </label>
        <input type="text" name="puntuazioa"><br>

        <input type="submit" value="Sortu">
    </form>
</body>

</html>