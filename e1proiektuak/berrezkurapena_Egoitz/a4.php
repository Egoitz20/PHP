<?php
// Behar diren "requiere" idatzi.
require_once "db.php";
require_once "interface.php";

// Definitu hemen Bideojokoa klasea.

class Bideojokoa implements Puntuagarria
{
    private ?DB $db = null;

    public ?int $id = null;
    public string $izenburua = "";
    public string $generoa = "";
    public ?int $urtea = null;
    public ?float $prezioa = 0.0;
    public ?int $puntuazioa = null;


    public function __construct(?DB $db = null, ?int $id = null, string $izenburua = "", string $generoa = "", ?int $urtea = null, ?float $prezioa = 0.0, ?int $puntuazioa = null)
    {
        $this->db = $db;
        $this->id = $id;
        $this->izenburua = $izenburua;
        $this->generoa = $generoa;
        $this->urtea = $urtea;
        $this->prezioa = $prezioa;
        $this->puntuazioa = $puntuazioa;
    }

    #[Override]
    public function puntuazioMaila(): string
    {
        if ($this->puntuazioa < 75) {
            return "Arrunta";
        } elseif ($this->puntuazioa >= 76 || $this->puntuazioa <= 89) {
            return "Ona";
        } else {
            return "Bikaina";
        }
    }
}

$db = new DB();

?>
<!DOCTYPE html>
<html lang="eu">

<head>
    <meta charset="UTF-8">
    <title>A4</title>
</head>

<body>
    <h1>4. ariketa</h1>
    <p>ID 1 daukan bideojokoaren datuak:</p>
    <?php
    $bideo = $db->selectById(1);

    if ($bideo) {
        echo "<ul>";
        echo "<li> ID: " . $bideo->id . "</li>";
        echo "<li> Izenburua: " . $bideo->izenburua . "</li>";
        echo "<li> Generoa: " . $bideo->generoa . "</li>";
        echo "<li> Urtea: " . $bideo->urtea . "</li>";
        echo "<li> Puntuazioa maila: " . $bideo->puntuazioMaila() . "</li>";
        echo "</ul>";
    } else {
        echo "<p>Ez da aurkitu ID hori duen bideojokorik.</p>";
    }

    ?>
</body>

</html>