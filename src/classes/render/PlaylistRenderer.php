<?php
namespace iutnc\deefy\render;

class PlaylistRenderer {
    const COMPACT = 1;
    const DETAILLE = 2;

    protected array $playlist;
    protected int $mode;

    public function __construct(array $playlist, int $mode = self::COMPACT) {
        $this->playlist = $playlist;
        $this->mode = $mode;
    }

    public function render(): string {
        $id = $this->playlist['idPlaylist'];
        $nom = htmlspecialchars($this->playlist['nomPlaylist'], ENT_QUOTES, 'UTF-8');

        if ($this->mode === self::DETAILLE) {
            return "<h2>Playlist : {$nom}</h2>";
        }
        return "<li><a href='index.php?action=selectionner-playlist&id={$id}'>{$nom}</a></li>";
    }
}