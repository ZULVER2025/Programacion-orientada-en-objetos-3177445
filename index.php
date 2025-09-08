<?php

require_once "carro.php";

//$carro1 = new Carro();

$carro1 = new Carro ("amarillo","Ferrari","Gallargo",500,200,2);
$Carro2 = new Carro ("lila","lamborghini","alpha",1500,200,2);
$Carro3 = new Carro ("negro","audi","A5",1200,200,4);
$Carro4 = new Carro ("Rosa","Mercedes","clase a",500,200,2);

var_dump($carro1);
var_dump($Carro2);
var_dump($carro3);
var_dump($carro4);