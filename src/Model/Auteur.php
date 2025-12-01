<?php
namespace App\Model;

class Auteur {
    private ?int $id = null;
    private ?string $nom = null;
    private ?string $prenom = null;

    public function getId(){
        return $this->id;
    }

    public function setId(?int $id){
        $this->id = $id;
    }

    public function getNom(){
        return $this->nom;
    }

    public function setNom(?string $nom){
        $this->nom = $nom;
    }


    public function getPrenom(){
        return $this->prenom;
    }
    public function setPrenom(?string $prenom){
            $this->prenom = $prenom;
        }

    

    
}