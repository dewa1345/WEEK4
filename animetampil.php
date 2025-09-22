<?php
require_once "animelist.php";
require_once "animebest.php";
require_once "animestyle.php";

$anime1 = new animebest(1, "Naruto", "Action, Adventure", "naruto.jpg", 8.5, "Masashi Kishimoto", "Studio Pierrot");

$anime2 = new animebest();
$anime2->setid(2);
$anime2->setnamaAnime("Attack on Titan");
$anime2->setgenreAnime("Action, Dark Fantasy");
$anime2->setgambarAnime("AOT.jpg");
$anime2->setratingAnime(9.0);
$anime2->setwriter("Hajime Isayama");
$anime2->setstudio("Wit Studio");

$animestyle1 = new animestyle("Shonen", $anime1);
$animestyle2 = new animestyle("Seinen", $anime2);


$animestyle1->tampilkanInfo();
$animestyle2->tampilkanInfo();
