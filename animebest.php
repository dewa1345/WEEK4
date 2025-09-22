<?php

require_once "animelist.php";

class animebest extends mahasiswa {
    private $writer;
    private $studio;

    public function __construct($id = null, $namaAnime = null, $genreAnime = null, $gambarAnime = null, $ratingAnime = null, $bestAnime = null, $studio = null) {
        parent::__construct($id, $namaAnime, $genreAnime, $gambarAnime, $ratingAnime);
        $this->writer = $bestAnime;
        $this->studio = $studio;
    }

    public function setwriter($writer) {
        $this->writer = $writer;
    }

    public function getwriter() {
        return $this->writer;
    }

    public function setstudio($studio) {
        $this->studio = $studio;
    }

    public function getstudio() {
        return $this->studio;
    }

    public function displayInfo() {
        echo "Writer: " . $this->getwriter() . "<br>";
        echo "Studio: " . $this->getstudio() . "<br>";
    }
}