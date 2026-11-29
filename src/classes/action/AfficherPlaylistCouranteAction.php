<?php
namespace iutnc\deefy\action;

use iutnc\deefy\repo\PlaylistRepository;
use iutnc\deefy\render\PlaylistRenderer;
use iutnc\deefy\render\TrackRenderer;

class AfficherPlaylistCouranteAction {
    public function execute(): string {
        $html = "<a href='index.php?action=afficher-playlists'>Retour</a><hr>";

        if (!isset($_SESSION['playlist_courante'])) {
            return $html . "<p>Aucune playlist courante.</p>";
        }

        $playlist = $_SESSION['playlist_courante'];
        $pistes = PlaylistRepository::getInstance()->getPistesByPlaylist((int)$playlist['idPlaylist']);

        $html .= (new PlaylistRenderer($playlist, PlaylistRenderer::DETAILLE))->render();
        $html .= "<h3>Pistes :</h3>";

        if (empty($pistes)) {
            $html .= "<p>Aucune piste.</p>";
        } else {
            $html .= "<ul>";
            foreach ($pistes as $piste) {
                $html .= (new TrackRenderer($piste))->render();
            }
            $html .= "</ul>";
        }

        $html .= "<a href='index.php?action=ajouter-piste'>Ajouter une piste</a>";
        return $html;
    }
}