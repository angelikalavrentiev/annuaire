<?php

namespace App\Models;

class Learner{
    private ?int $id;
    private ?string $prenom;
    private ?string $nom;
    private ?string $email;
    private ?string $promo;
    private $competences;

    public function __construct(
        ?int $id = null,
        ?string $prenom = null,
        ?string $nom = null,
        ?string $email = null,
        ?string $promo = null,
        $competences = null
    ){
        $this->id = $id;
        $this->prenom = $prenom;
        $this->nom = $nom;
        $this->email = $email;
        $this->promo = $promo;
        $this->competences = $competences;
    }

    public function getId(): ?int{
        return $this->id;
    }

    public function setId(?int $id): self{
        $this->id = $id;
        return $this;
    }

    public function getPrenom(): ?string{
        return $this->prenom;
    }

    public function setPrenom(?string $prenom): self{
        $this->prenom = $prenom;
        return $this;
    }

    public function getNom(): ?string{
        return $this->nom;
    }

    public function setNom(?string $nom): self{
        $this->nom = $nom;
        return $this;
    }

    public function getEmail(): ?string{
        return $this->email;
    }

    public function setEmail(?string $email): self{
        $this->email = $email;
        return $this;
    }

    public function getPromo(): ?string{
        return $this->promo;
    }

    public function setPromo(?string $promo): self{
        $this->promo = $promo;
        return $this;
    }

    public function getCompetences(){
        return $this->competences;
    }

    public function setCompetences($competences): self{
        $this->competences = $competences;
        return $this;
    }
}
