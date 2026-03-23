<?php 
class Livre{
    private string $titre;
    private bool $disponible;
    public function __construct(string $titre){
        $this->titre= $titre;
        $this->disponible = true;
    }
    public function emprunter(): void{
        $this->disponible = false;
    }
    public function retourner(): void{
        $this->disponible = true;
        
    }
    public function toString(): string {
        $etat = $this->disponible ? "Disponible" : "Emprunté";
        $lesInfos = "Titre : " . $this->titre;
        $lesInfos = "Etat : " . $etat;
        return $lesInfos ;
    }
    public function getTitre(): string{
        return $this->titre;
    }
    public function estDisponible(): bool{
        return $this->disponible;
    }
}