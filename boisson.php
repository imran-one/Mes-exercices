<?php
class Boisson
{
    public string $nom;
    public float $prix;
}

$cafe = new Boisson();
$cafe->nom = 'Café noir';
$cafe->prix = 10;


$the = new Boisson();
$the->nom = 'Thé à la menthe';
$the->prix = 12;

echo $cafe->nom .'<br>'. $cafe->prix .' DH <br>'. $the->nom .'<br>'. $the->prix .' DH';
