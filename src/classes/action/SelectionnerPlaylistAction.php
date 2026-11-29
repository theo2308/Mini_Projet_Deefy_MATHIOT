<?php
namespace iutnc\deefy\action;

use iutnc\deefy\repo\PlaylistRepository;

class SelectionnerPlaylistAction {
    public function execute(): string {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $playlist = PlaylistRepository::getInstance()->getPlaylistById((int)$id);
            if ($playlist) {
                $_SESSION['playlist_courante'] = $playlist;
            }
        }
        header("Location: index.php?action=afficher-playlist-courante");
        exit();
    }
}