<?php
class mahasiswa {
    // Properties
    protected $id,
    $namaAnime,
    $genreAnime,
    $gambarAnime,
    $ratingAnime;

    public function __construct($id, $namaAnime, $genreAnime, $gambarAnime, $ratingAnime) {
        $this->id = $id;
        $this->namaAnime = $namaAnime;
        $this->genreAnime = $genreAnime;
        $this->gambarAnime = $gambarAnime;
        $this->ratingAnime = $ratingAnime;
    }
    
    public function setid($id) {
        $this->id = $id;

    }
    public function getid() {
        return $this->id;
    }
    public function setnamaAnime($namaAnime) {
        $this->namaAnime = $namaAnime;
    }
    public function getnamaAnime() {
        return $this->namaAnime;
    }
    public function setgenreAnime($genreAnime) {
        $this->genreAnime = $genreAnime;
    }
    public function getgenreAnime() {
        return $this->genreAnime;
    }
    public function setgambarAnime($gambarAnime) {
        $this->gambarAnime = $gambarAnime;
    }
    public function getgambarAnime() {
        return $this->gambarAnime;
    }
    public function setratingAnime($ratingAnime) {
        $this->ratingAnime = $ratingAnime;
    }
    public function getratingAnime() {
        return $this->ratingAnime;
    }

    public function tampilkanInfo() {
        echo "ID: " . $this->getid() . "<br>";
        echo "Nama Anime: " . $this->getnamaAnime() . "<br>";
        echo "Genre Anime: " . $this->getgenreAnime() . "<br>";
        echo "<img src='img/" . $this->getgambarAnime() . "' alt='" . $this->getnamaAnime() . "' style='width:150px;'><br>";
        echo "Rating Anime: " . $this->getratingAnime() . "<br>";
    }
}