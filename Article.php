<?php

// TODO: Inclure Content.php avec require_once
require_once __dir__ . "/Content.php" ;

class Article extends Content {
    private string $title ;
    private ?string $body ;
    private bool $isPublished = false ;
    private static int $totalArticles = 0 ;
    
    public function __construct(string $author , string $title , ?string $body = null ){
        parent::__construct($author);
        $this->title = $title ;
        $this->body = $body ;
        self::$totalArticles++ ;


    }

    public function getTitle(){
        return $this->title ;
    }
    public function getbody(){
        return $this->body ;
    }
    public function isPublished(){
        return $this->isPublished ;
    }
    
    public function setTitle(string $title){
        if($title == null || $title == ''){
            throw new InvalidArgumentException("Le titre ne peut pas être vide");
        }
        $this->title = $title ;
    }
    public function setbody(string $body){
        if($body == null || $body == ''){
            throw new InvalidArgumentException("Le corps ne peut pas être vide");
        }
            $this->body = $body ;
    }


    public function publish(){
        $this->isPublished = true;
    }

    public function getType(){
        return "Article";
    }
    public static function getTotalArticles(){
        return self::$totalArticles;
    }


    public function __toString(){
        return "Article: $this->title par {$this->getAuthor()} (créé le {$this->getCreateAt()})\nStatut: Publié/Brouillon\nExtrait: {100 chars}..." . PHP_EOL ;
    }
}


// TODO: Déclarer la classe Article qui hérite de Content

    // TODO: Propriété private $title (string)
    
    // TODO: Propriété private $body (?string)
    
    // TODO: Propriété private $isPublished (bool) = false par défaut
    
    // TODO: Propriété static private $totalArticles (int) = 0
    
    
    // TODO: Constructeur - paramètres: string $author, string $title, ?string $body = null
    // Appeler parent::__construct($author)
    // Initialiser $title et $body
    // Incrémenter self::$totalArticles
    
    
    // TODO: Getter getTitle() - retourne string
    
    
    // TODO: Getter getBody() - retourne ?string
    
    
    // TODO: Getter isPublished() - retourne bool
    
    
    // TODO: Setter setTitle(string $title) - retourne void
    // Valider: si vide, throw new InvalidArgumentException("Le titre ne peut pas être vide")
    
    
    // TODO: Setter setBody(?string $body) - retourne void
    // Valider: si non null et vide, throw new InvalidArgumentException("Le corps ne peut pas être vide")
    
    
    // TODO: Implémenter publish() - retourne void
    // Mettre $isPublished à true
    
    
    // TODO: Implémenter getType() - retourne string
    // Retourner "Article"
    
    
    // TODO: Méthode static getTotalArticles() - retourne int
    // Retourner self::$totalArticles
    
    
    // TODO: Méthode magique __toString() - retourne string
    // Format: "Article: {title} par {author} (créé le {date})\nStatut: Publié/Brouillon\nExtrait: {100 chars}..."
    // Utiliser PHP_EOL pour les sauts de ligne