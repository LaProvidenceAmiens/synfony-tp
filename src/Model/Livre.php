<?php
namespace App\Model;


class Livre {
    private ?string $titre = null;
    private ?int $annee = null;
    private ?Auteur $auteur = null;

    public function getTitre() : ?string {
        return $this->titre;
    }
    public function getAnnee() : ?int {
        return $this->annee;
    }

    public function getAuteur() : ?Auteur {
        return $this->auteur;
    }

    public function setAuteur(?Auteur $auteur){
        $this->auteur = $auteur;
    }
    public function setTitre(string $titre){
        $this->titre = $titre;
    }
    public function setAnnee(int $annee){
        $this->annee = $annee;
    }


}