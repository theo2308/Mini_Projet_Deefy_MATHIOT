<?php
namespace iutnc\deefy\action;

use iutnc\deefy\repo\PlaylistRepository;
use iutnc\deefy\render\PlaylistRenderer;

class AfficherPlaylistsAction {
    public function execute(): string {
        $repo = PlaylistRepository::getInstance();
        $playlists = $repo->getAllPlaylists();

        $html = "<h1>Mes Playlists</h1><ul>";
        foreach ($playlists as $p) {
            $renderer = new PlaylistRenderer($p, PlaylistRenderer::COMPACT);
            $html .= $renderer->render();
        }
        $html .= "</ul>";
        $html .= '<a href="index.php?action=accueil"><button type="button">Accueil</button></a> | ';
        $html .= "<a href='index.php?action=creer-playlist'>Créer une playlist vide</a> | ";
        $html .= "<a href='index.php?action=afficher-playlist-courante'>Playlist courante</a>";

        return $html;
    }
}