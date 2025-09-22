<?php
require_once "animelist.php";

class animestyle {
    protected $styleAnime;
    protected mahasiswa $namaAnime;
    
    public function __construct($styleAnime = null, mahasiswa $namaAnime) {
        $this->styleAnime = $styleAnime;
        $this->namaAnime = $namaAnime;
    }

    public function setstyleAnime($styleAnime) {
        $this->styleAnime = $styleAnime;
    }

    public function getstyleAnime() {
        return $this->styleAnime;
    }

    public function setnamaAnime(mahasiswa $namaAnime) {
        $this->namaAnime = $namaAnime;
    }

    public function getnamaAnime() {
        return $this->namaAnime;
    }

    public function tampilkanInfo() {
        $this->namaAnime->tampilkanInfo();
        echo "Style Anime: " . $this->getstyleAnime() . "<br>";
        $this->namaAnime->tampilkanInfo();
    }


}
?>