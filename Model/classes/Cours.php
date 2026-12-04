<?php
declare(strict_types=1);

require_once __DIR__ .'/../Dao/CoursDao.php';

class Cours extends CoursDao{
    private ?int $id_cours;
    private string $titre;
    private string $description;
    private ?int $duree;


    public function __construct(?int $id_cours=null,string $titre='',string $description='', ?int $duree=null, ?PDO $pdo=null){
        parent::__construct($pdo);
        $this->id_cours=$id_cours;
        $this->titre=$titre;
        $this->description=$description;
        $this->duree=$duree;
    }
    public function getId(): ?int{
        return $this->id_cours;
    }
  
    public function getTitre(): string{
        return $this->titre;
    }
    public function getDescription(): string{
        return $this->description;
    }

    public function getDuree(): ?int{
        return $this->duree;
    }
    public function setTitre(string $titre): void{
        $this->titre=$titre;
    }

    public function setDescription(string $description): void{
        $this->description=$description;
    }

    public function setDuree(?int $duree): void{
        $this->duree=$duree;
    }
}







