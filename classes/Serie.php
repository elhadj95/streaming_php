<?php

class Serie extends Video {

    private $nombreSaisons;
    private $statut;
    private $episodes = [];

    public function __construct($id, $titre, $duree, $nombreSaisons) {

        parent::__construct($id, $titre, $duree);

        $this->nombreSaisons = $nombreSaisons;

    }

    public function ajouterEpisode(Episode $episode): void {

        $this->episodes[] = $episode;

    }

    public function supprimerEpisode($numero): bool {

        foreach ($this->episodes as $index => $episode) {

            if ($episode->getNumero() == $numero) {

                unset($this->episodes[$index]);
                return true;

            }

        }

        return false;

    }

    public function getNombreEpisodes(): int {

        return count($this->episodes);

    }

    public function getDureeTotale(): int {

        $total = 0;

        foreach ($this->episodes as $episode) {

            $total += $episode->getDuree();

        }

        return $total;

    }

    public function listerEpisodes(): string {

        foreach ($this->episodes as $episode) {

            echo $episode->afficherDetails() . "<br>";

        }

    }
        
    public function getType(): string {
        return "Serie";
    }

    public function afficherDetails(): string {

        return "Serie : " . $this->titre;

    }

}