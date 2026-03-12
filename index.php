<?php

require "autoload.php";

// Création d'un film
$film = new Film("1", "Inception", 148, 160000000);

// Création d'une série
$serie = new Serie("2", "Breaking Bad", 50, 5);

$episode1 = new Episode(1, "Pilot", "Premier épisode", 45);
$episode2 = new Episode(2, "Cat's in the Bag", "Deuxième épisode", 48);

// Ajouter les épisodes à la série
$serie->ajouterEpisode($episode1);
$serie->ajouterEpisode($episode2);

// Création du catalogue
$catalogue = new Catalogue();

// Ajouter les vidéos
$catalogue->ajouterVideo($film);
$catalogue->ajouterVideo($serie);

// Afficher les vidéos
echo "=== Catalogue ===<br>";
$catalogue->listerVideos();

echo "<br>=== Episodes de la série ===<br>";
$serie->listerEpisodes();

echo "<br>Nombre d'épisodes : " . $serie->getNombreEpisodes();
echo "<br>Durée totale : " . $serie->getDureeTotale() . " minutes";