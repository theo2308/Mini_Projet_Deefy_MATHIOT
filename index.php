<?php
require_once __DIR__ . '/vendor/autoload.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use iutnc\deefy\dispatch\Dispatcher;
use iutnc\deefy\repo\PlaylistRepository;
use iutnc\deefy\action\AfficherPlaylistsAction;
use iutnc\deefy\action\SelectionnerPlaylistAction;
use iutnc\deefy\action\AfficherPlaylistCouranteAction;
use iutnc\deefy\action\CreerPlaylistAction;
use iutnc\deefy\action\AjouterPisteAction;
use iutnc\deefy\action\AccueilAction;

PlaylistRepository::setConfig(__DIR__ . '/config.ini');

$dispatcher = new Dispatcher();
$dispatcher->addRoute('accueil', AccueilAction::class);
$dispatcher->addRoute('afficher-playlists', AfficherPlaylistsAction::class);
$dispatcher->addRoute('selectionner-playlist', SelectionnerPlaylistAction::class);
$dispatcher->addRoute('afficher-playlist-courante', AfficherPlaylistCouranteAction::class);
$dispatcher->addRoute('creer-playlist', CreerPlaylistAction::class);
$dispatcher->addRoute('ajouter-piste', AjouterPisteAction::class);

$dispatcher->run();