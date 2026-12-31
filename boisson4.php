<?php
class Boisson
{
    private string $nom;
    private float $prix;

    public function __construct(string $nom, float $prix)
    {
        $this->nom = $nom;
        $this->prix = $prix;
    }
    public function decrire(): string
    {
        return $this->nom . ' : '. $this->prix . ' DH';
    }
    public function prixPour(int $quantite)
    {
        $totalprix = $quantite * $this->prix;
        return $quantite .' de '.$this->nom.' : '.$totalprix.' DH';
    }
    public function getNom(){
        return $this->nom;
    }
    public function getprix(){
        return $this->prix;
    }
}

$cafe = new Boisson('Café noir', 10);
/*echo $cafe->decrire();  //---Café noir--:--10--DH
echo $cafe->prixPour(3); //--3--d--Café noi--:--30--DH
*/
echo $cafe->getNom().' : '.$cafe->getprix();