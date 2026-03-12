<?php

class Film extends Video {

    private $budget;
    private $boxOffice;
    private $langueOriginale;

    public function __construct(string $id, string $titre, string $duree, float $budget) {

        parent::__construct($id, $titre, $duree);

        $this->budget = $budget;

    }

    public function getType(): string {
        return "Film";
    }

    public function afficherDetails(): string {

        return "Film : " . $this->titre . " (" . $this->formaterDuree() . ")";

    }

}