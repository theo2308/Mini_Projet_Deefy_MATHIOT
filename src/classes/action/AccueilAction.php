<?php
namespace iutnc\deefy\action;

class AccueilAction {
    public function execute(): string {
        $html = "<h1>Deefy - Accueil</h1>";
        $html .= "<nav><ul>";
        $html .= "<li><a href='index.php?action=afficher-playlists'>Mes playlists</a></li>";
        $html .= "<li><a href='index.php?action=creer-playlist'>Créer une playlist vide</a></li>";
        $html .= "</ul></nav>";

        return $html;
    }
}