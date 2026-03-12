<?php

abstract class Video {

    protected string $id;
    protected string $titre;
    protected string $description;
    protected int $duree;
    protected int $anneePublication;
    protected $realisateur;
    protected $genre;
    protected $notation;
    protected $urlAffiche;
    protected $dateAjout;

    public function __construct(string $id, string $titre, int $duree) {

        $this->id = $id;
        $this->titre = $titre;
        $this->duree = $duree;
        $this->dateAjout = new DateTime();

}

public function getTitre() {
        return $this->titre;
}

public function formaterDuree(): string {

        $heures = floor($this->duree / 60);
        $minutes = $this->duree % 60;

        if ($heures > 0) {
            return $heures . "h" . $minutes;
        }

        return $minutes . "min";
    }

    abstract public function afficherDetails(): string;

    abstract public function getType(): string;
}