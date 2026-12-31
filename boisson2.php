<?php
class Boisson
{
    public string $nom;
    public float $prix;

    public function __construct(string $nom, float $prix)
    {
        $this->nom = $nom;
        $this->prix = $prix;
    }
}

$cafe = new Boisson('Café noir', 10);
echo $cafe->nom . ' : ' . $cafe->prix . ' DH'; //---Café noir--:--10--DH