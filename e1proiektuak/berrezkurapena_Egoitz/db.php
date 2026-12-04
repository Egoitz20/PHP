<?php

class DB
{
    private ?PDO $konexioa = null;
    private string $host;
    private string $user;
    private string $pass;
    private string $db;

    /**
     * Eraikitzailea.
     */
    public function __construct()
    {
        $this->host = "localhost";
        $this->user = "wesuser";
        $this->pass = "123456";
        $this->db   = "e1berrezkurapena";
    }

    /**
     * Konexioa ireki eta gorde atributu moduan.
     */
    public function konektatu(): PDO
    {
        $dsn = "mysql:host=$this->host;dbname=$this->db;charset=utf8mb4";
        $aukerak = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $this->konexioa = new PDO($dsn, $this->user, $this->pass, $aukerak);
        } catch (PDOException $e) {
            // Errore bat egon bada, bukatu aplikazioa.
            printf("Konexio errorea: %s\n", $e->getMessage());
            die();
        }
        return $this->konexioa;
    }

    /**
     * Bueltatu konexio atributua (irekita ez badago, ireki).
     */
    public function getKonexioa(): PDO
    {
        if ($this->konexioa === null) {
            $this->konektatu();
        }
        return $this->konexioa;
    }

    /**
     * Destruktorea: PDO-n konexioa ixteko nahikoa da null esleitzea.
     */
    public function __destruct()
    {
        $this->konexioa = null;
    }

    //
    // 1. ARIKETA: GARATU BEHAR DIREN METODOAK
    // Kontsulta guztiek prepared statement-ak erabili behar dituzte.
    //

    // SELECT * FROM bideojokoak
    // Bedieojoko guztiak bueltatuko ditu array asoziatiboen array batean.
    public function selectAll(): array
    {

        $sql = "SELECT * FROM bideojokoak";

        $stmt = $this->getKonexioa()->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // INSERT INTO bideojokoak (izenburua, generoa, urtea, prezioa, puntuazioa) VALUES (:izenburua, :generoa, ...)
    // Txertatutako erregistroaren id-a bueltatuko du.
    public function insert(string $izenburua, string $generoa, int $urtea, float $prezioa, int $puntuazioa): int
    {

        $sql = "INSERT INTO bideojokoak (izenburua, generoa, urtea, prezioa, puntuazioa) 
        VALUES (:izenburua, :generoa, :urtea, :prezioa, :puntuazioa)";

        $stmt = $this->getKonexioa()->prepare($sql);
        $stmt->execute([
            'izenburua' => $izenburua,
            'generoa' => $generoa,
            'urtea' => $urtea,
            'prezioa' => $prezioa,
            'puntuazioa' => $puntuazioa
        ]);

        return (int) $this->getKonexioa()->lastInsertId($sql);
    }

    // SELECT * FROM bideojokoak WHERE id = :id
    // Bideojokoa OBJEKTU MODUAN bueltatuko du, edo false ez badago.
    public function selectById(int $id)
    {
        $sql = "SELECT * FROM bideojokoak WHERE id = :id";


        $stmt = $this->getKonexioa()->prepare($sql);
        $stmt->execute([
            'id' => $id
        ]);

        $emaitza = $stmt->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Bideojokoa::class);

        return $emaitza !== false;
    }

    // DELETE FROM bideojokoak WHERE id = :id
    public function delete(int $id): void
    {

        $sql = "DELETE FROM bideojokoak WHERE id = :id";

        $stmt = $this->getKonexioa()->prepare($sql);
        $stmt->execute([
            'id' => $id
        ]);
    }
}
