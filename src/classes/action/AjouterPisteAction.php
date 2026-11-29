<?php
namespace iutnc\deefy\action;

use iutnc\deefy\repo\PlaylistRepository;

class AjouterPisteAction {
    public function execute(): string {
        $html = "<a href='index.php?action=afficher-playlist-courante'>Retour</a><hr>";

        if (!isset($_SESSION['playlist_courante'])) {
            return $html . "<p>Aucune playlist courante.</p>";
        }

        $playlist = $_SESSION['playlist_courante'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = trim($_POST['titre'] ?? '');
            $artiste = trim($_POST['artiste'] ?? '');
            if ($titre !== '' && $artiste !== '') {
                PlaylistRepository::getInstance()->ajouterPiste($titre, $artiste, (int)$playlist['idPlaylist']);
                header("Location: index.php?action=afficher-playlist-courante");
                exit();
            }
            $html .= "<p>Champs manquants.</p>";
        }

        $html .= "<form method='POST' action='index.php?action=ajouter-piste'>";
        $html .= "<input type='text' name='titre' placeholder='Titre' required>";
        $html .= "<input type='text' name='artiste' placeholder='Artiste' required>";
        $html .= "<button type='submit'>Ajouter</button>";
        $html .= "</form>";

        return $html;
    }
}