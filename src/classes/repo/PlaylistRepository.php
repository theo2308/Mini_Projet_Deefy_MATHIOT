<?php
namespace iutnc\deefy\repo;

class PlaylistRepository {
    protected \PDO $pdo;
    protected static ?PlaylistRepository $instance = null;
    protected static array $config = [];

    protected function __construct(array $conf) {
        $this->pdo = new \PDO($conf['dsn'], $conf['user'], $conf['pass'], [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION
        ]);
    }

    public static function getInstance() {
        if (is_null(static::$instance)) {
            static::$instance = new static(self::$config);
        }
        return static::$instance;
    }

    public static function setConfig(string $file) {
        $conf = parse_ini_file($file);
        if ($conf === false) {
            throw new \Exception("Error reading configuration file");
        }
        self::$config = [ 
            'dsn'  => "{$conf['driver']}:host={$conf['host']};dbname={$conf['database']}",
            'user' => $conf['username'],
            'pass' => $conf['password'] 
        ];
    }

public function getAllPlaylists(): array {
        $query = "SELECT * FROM Playlist";
        $stmt = $this->pdo->query($query);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getPlaylistById(int $id): ?array {
        $query = "SELECT * FROM Playlist WHERE idPlaylist = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['id' => $id]);
        $res = $stmt->fetch(\PDO::FETCH_ASSOC);
        if ($res) {
            return $res;
        }
        return null;
    }

    public function getPistesByPlaylist(int $idPlaylist): array {
        $query = "SELECT * FROM Piste WHERE idPlaylist = :idPlaylist";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['idPlaylist' => $idPlaylist]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function creerPlaylist(string $nom): void {
        $query = "INSERT INTO Playlist (nomPlaylist) VALUES (:nom)";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['nom' => $nom]);
    }

    public function ajouterPiste(string $titre, string $artiste, int $idPlaylist): void {
        $query = "INSERT INTO Piste (titre, artiste, idPlaylist) VALUES (:titre, :artiste, :idPlaylist)";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([
            'titre' => $titre,
            'artiste' => $artiste,
            'idPlaylist' => $idPlaylist
        ]);
    }

    public function lastInsertId(): string {
        return $this->pdo->lastInsertId();
    }
}