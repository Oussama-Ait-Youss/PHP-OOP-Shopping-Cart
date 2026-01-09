<?php


abstract class Content {
    protected  string $id  ;
    protected  string $author ;
    protected  string $createdAt ;

    public function __construct($aut){
        $this->author = $aut ;
        $this -> id = (string)rand();
        $this->createdAt = date('Y-m-d H:i:s');

    }
    // getters;
    public function getId(){
        return $this->id;
    }
    public function getAuthor(){
        return $this->author;
    }
    public function getCreateAt(){
        return $this->createdAt;
    }

    public function getFormattedDate():string{
        $var = date('d/m/Y H:i', strtotime($this->createdAt));
        return $var;
    }

     abstract public function publish();
     abstract public function getType();

}
// TODO: Déclarer la classe abstraite Content

    // TODO: Propriété protected $id (string)
    
    // TODO: Propriété protected $author (string)
    
    // TODO: Propriété protected $createdAt (string)
    
    
    // TODO: Constructeur - paramètre: string $author
    // Générer $id avec rand()
    // Initialiser $createdAt avec date('Y-m-d H:i:s')
    
    
    // TODO: Getter getId() - retourne string
    
    
    // TODO: Getter getAuthor() - retourne string
    
    
    // TODO: Getter getCreatedAt() - retourne string
    
    
    // TODO: Méthode getFormattedDate() - retourne string
    // Utiliser: date('d/m/Y H:i', strtotime($this->createdAt))
    
    
    // TODO: Méthode abstraite publish() - retourne void
    
    
    // TODO: Méthode abstraite getType() - retourne string