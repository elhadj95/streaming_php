<?php

class Utilisateur {

    private $id;
    private $nom;
    private $email;
    private $dateInscription;
    private $abonnementActif;
    private $historique = [];
    private $playlists = [];

    public function __construct($id, $nom, $email) {

        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
        $this->dateInscription = new DateTime();
        $this->abonnementActif = true;

    }

    public function creerPlaylist($nom) {

        $playlist = new Playlist($nom);

        $this->playlists[] = $playlist;

        return $playlist;

    }

    public function afficherProfil() {

        return "Utilisateur : " . $this->nom . " (" . $this->email . ")";

    }

}