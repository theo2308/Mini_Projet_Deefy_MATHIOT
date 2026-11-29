<?php
namespace iutnc\deefy\render;

class TrackRenderer {
    protected array $track;

    public function __construct(array $track) {
        $this->track = $track;
    }

    public function render(): string {
        $titre = htmlspecialchars($this->track['titre'], ENT_QUOTES, 'UTF-8');
        $artiste = htmlspecialchars($this->track['artiste'], ENT_QUOTES, 'UTF-8');
        return "<li>{$titre} - {$artiste}</li>";
    }
}