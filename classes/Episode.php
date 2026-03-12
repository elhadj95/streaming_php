<?php

class Episode {

    private $numero;
    private $titre;
    private $description;
    private $duree;
    private $dateDiffusion;

    public function __construct(int $numero, string $titre, string $description, int $duree) {

        $this->numero = $numero;
        $this->titre = $titre;
        $this->description = $description;
        $this->duree = $duree;
        $this->dateDiffusion = new DateTime();


    }

    public function afficherDetails() {

        return "Episode " . $this->numero . " : " . $this->titre . " (" . $this->duree . "min)";

    }

}