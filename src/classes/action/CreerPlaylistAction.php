<?php
namespace iutnc\deefy\action;

use iutnc\deefy\repo\PlaylistRepository;

class CreerPlaylistAction {
    public function execute(): string {
        $html = "<a href='index.php?action=afficher-playlists'>Retour</a><hr>";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nomPlaylist'] ?? '');
            if ($nom !== '') {
                $repo = PlaylistRepository::getInstance();
                $repo->creerPlaylist($nom);
                $_SESSION['playlist_courante'] = $repo->getPlaylistById((int)$repo->lastInsertId());
                header("Location: index.php?action=afficher-playlist-courante");
                exit();
            }
            $html .= "<p>Nom invalide.</p>";
        }

        $html .= "<form method='POST' action='index.php?action=creer-playlist'>";
        $html .= "<input type='text' name='nomPlaylist' required>";
        $html .= "<button type='submit'>Créer</button>";
        $html .= "</form>";

        return $html;
    }
}