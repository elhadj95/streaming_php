<?php

class Playlist {

    private $nom;
    private $videos = [];

    public function __construct($nom) {

        $this->nom = $nom;

    }

    public function ajouterVideo(Video $video) {

        $this->videos[] = $video;

    }

    public function afficherDetails() {

        return "Playlist : " . $this->nom . " (" . count($this->videos) . " videos)";

    }

}