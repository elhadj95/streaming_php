<?php

class Catalogue {

    private $videos = [];

    public function ajouterVideo(Video $video) {

        $this->videos[] = $video;

    }

    public function listerVideos() {

        foreach ($this->videos as $video) {

            echo $video->afficherDetails() . "<br>";

        }

    }

}